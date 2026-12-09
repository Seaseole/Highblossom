<?php

declare(strict_types=1);

namespace App\Support\Tables;

use Illuminate\Database\Eloquent\Builder;

/**
 * Turns the filter bar's state into a constrained query.
 *
 * Every value that reaches this class has already travelled through the
 * browser, so nothing is trusted: a column is only touched if
 * {@see TableSchema} described it, a select value is only used if it is one of
 * that column's own options, and a text term has its LIKE wildcards escaped so
 * a reader searching for `100%` searches for `100%` and not for everything.
 */
final class FilterApplier
{
    /**
     * Apply search, filters and ordering to a query.
     *
     * @param array<string, Column> $columns
     * @param array<string, mixed>  $filters
     */
    public function apply(
        Builder $query,
        array $columns,
        string $search,
        array $filters,
        string $sort,
        string $direction,
    ): Builder {
        $this->applySearch($query, $columns, $search);
        $this->applyFilters($query, $columns, $filters);
        $this->applySort($query, $columns, $sort, $direction);

        return $query;
    }

    /**
     * Match the search term against every column the page marked searchable.
     *
     * @param array<string, Column> $columns
     */
    public function applySearch(Builder $query, array $columns, string $search): void
    {
        $term = trim($search);

        if ($term === '') {
            return;
        }

        $searchable = [];

        foreach ($columns as $name => $column) {
            if ($column->searchable) {
                $searchable[] = $name;
            }
        }

        if ($searchable === []) {
            return;
        }

        $pattern = $this->contains($term);

        $query->where(function (Builder $query) use ($searchable, $pattern): void {
            foreach ($searchable as $name) {
                $this->whereLike($query, $name, $pattern, 'or');
            }
        });
    }

    /**
     * Apply each active filter, skipping anything the schema does not describe.
     *
     * @param array<string, Column> $columns
     * @param array<string, mixed>  $filters
     */
    public function applyFilters(Builder $query, array $columns, array $filters): void
    {
        foreach ($filters as $name => $value) {
            $column = $columns[$name] ?? null;

            if (! $column instanceof Column) {
                continue;
            }

            switch ($column->control) {
                case FilterControl::Text:
                    $this->applyText($query, $column, $value);
                    break;
                case FilterControl::Select:
                    $this->applySelect($query, $column, $value);
                    break;
                case FilterControl::Boolean:
                    $this->applyBoolean($query, $column, $value);
                    break;
                case FilterControl::Date:
                    $this->applyRange($query, $column, $value, true);
                    break;
                case FilterControl::Number:
                    $this->applyRange($query, $column, $value, false);
                    break;
            }
        }
    }

    /**
     * Order by a described column, falling back to the model's own default.
     *
     * @param array<string, Column> $columns
     */
    public function applySort(Builder $query, array $columns, string $sort, string $direction): void
    {
        if ($sort === '' || ! isset($columns[$sort])) {
            return;
        }

        $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
    }

    /**
     * A contains-match, with the term's own wildcards neutralised.
     *
     * @param mixed $value
     */
    private function applyText(Builder $query, Column $column, $value): void
    {
        if (! is_scalar($value)) {
            return;
        }

        $term = trim((string) $value);

        if ($term === '') {
            return;
        }

        $this->whereLike($query, $column->name, $this->contains($term));
    }

    /**
     * Match any of the chosen values, ignoring ones the column does not offer.
     *
     * @param mixed $value
     */
    private function applySelect(Builder $query, Column $column, $value): void
    {
        $values = is_array($value) ? $value : [$value];

        $values = array_values(array_filter($values, static fn ($item): bool => is_scalar($item)));
        $values = array_map(static fn ($item): string => (string) $item, $values);

        $allowed = $column->allowedValues();

        if ($allowed !== []) {
            $values = array_values(array_intersect($values, $allowed));
        }

        if ($values === []) {
            return;
        }

        $query->whereIn($column->name, $values);
    }

    /**
     * Match a yes/no answer.
     *
     * A boolean chip holds one value, but the query string has no way to say
     * that: every chip is written as `filter[column][]`, so a yes/no filter
     * arrives as a one-item array. The first usable item is taken rather than
     * refusing the whole filter.
     *
     * @param mixed $value
     */
    private function applyBoolean(Builder $query, Column $column, $value): void
    {
        if (is_array($value)) {
            $value = array_values(array_filter(
                $value,
                static fn ($item): bool => is_scalar($item) && $item !== '',
            ))[0] ?? null;
        }

        if ($value === null || $value === '' || ! is_scalar($value)) {
            return;
        }

        $query->where($column->name, filter_var($value, FILTER_VALIDATE_BOOLEAN));
    }

    /**
     * Match a from/to or min/max pair, either end optional.
     *
     * Dates compare on the calendar day so a timestamp column filters by the
     * day a reader actually sees, not by midnight.
     *
     * @param mixed $value
     */
    private function applyRange(Builder $query, Column $column, $value, bool $asDate): void
    {
        if (! is_array($value)) {
            return;
        }

        $from = $value['from'] ?? $value['min'] ?? null;
        $to = $value['to'] ?? $value['max'] ?? null;

        if (is_scalar($from) && (string) $from !== '') {
            $asDate
                ? $query->whereDate($column->name, '>=', (string) $from)
                : $query->where($column->name, '>=', $from);
        }

        if (is_scalar($to) && (string) $to !== '') {
            $asDate
                ? $query->whereDate($column->name, '<=', (string) $to)
                : $query->where($column->name, '<=', $to);
        }
    }

    /**
     * Build a contains-pattern, escaping the characters LIKE treats as syntax.
     *
     * The escape character is `!` rather than the usual backslash because
     * SQLite does not treat a backslash as an escape inside LIKE without an
     * explicit ESCAPE clause — and the same clause is the only portable way to
     * make `100%` mean one hundred percent rather than "anything".
     */
    private function contains(string $term): string
    {
        return '%'.$this->escapeLike($term).'%';
    }

    /**
     * Apply a LIKE comparison that honours the escape character above.
     */
    private function whereLike(Builder $query, string $column, string $pattern, string $boolean = 'and'): void
    {
        $wrapped = $query->getQuery()->getGrammar()->wrap($column);

        $query->whereRaw($wrapped." like ? escape '!'", [$pattern], $boolean);
    }

    /**
     * Escape the characters LIKE treats as syntax.
     */
    private function escapeLike(string $value): string
    {
        return str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $value);
    }
}
