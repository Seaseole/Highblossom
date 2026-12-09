<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Support\Tables\Column;
use App\Support\Tables\FilterApplier;
use App\Support\Tables\FilterControl;
use App\Support\Tables\TableSchema;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * A filter bar and a page of records that update each other without a reload.
 *
 * The columns come from the model's own table, so the component can offer a
 * filter for *any* column the table has — not only the handful a page happened
 * to hand-write. A page declares only what the schema cannot know: which values
 * a status accepts, which relation names a foreign key, which columns the
 * search box covers.
 *
 * Everything that arrives from the browser is re-checked here. The `#[Locked]`
 * properties are the component's configuration and must never be rewritten by
 * a request; the URL-bound properties are user input and are only ever used
 * after being matched against the described columns.
 */
final class RecordTable extends Component
{
    use WithPagination;

    /** How many records a reader may ask to see at once. */
    private const MIN_PER_PAGE = 5;

    /** @var int */
    private const MAX_PER_PAGE = 100;

    // ---------------------------------------------------------------- config

    /** @var class-string<Model> */
    #[Locked]
    public string $model = '';

    /** The view that renders this table's rows, given `$records`. */
    #[Locked]
    public string $view = '';

    /** The ability a reader must hold to see these records at all. */
    #[Locked]
    public string $ability = '';

    /** @var array<string, string> Column name to human label. */
    #[Locked]
    public array $labels = [];

    /** @var array<int, string> Columns the search box covers. */
    #[Locked]
    public array $searchable = [];

    /** @var array<string, array<string, string>|string> Declared pickers, or a relation name. */
    #[Locked]
    public array $selects = [];

    /** @var array<int, string> Pickers that start hidden behind "Filter". */
    #[Locked]
    public array $optional = [];

    /** @var array<int, string> */
    #[Locked]
    public array $eagerLoad = [];

    /** @var array<int, string> Extra columns never to offer. */
    #[Locked]
    public array $hidden = [];

    /**
     * Relations to count alongside each row, as `withCount()` takes them.
     *
     * A table that prints "12 blocks" needs the count in the same query as the
     * page of rows; without this the view would have to count per row.
     *
     * @var array<int, string>
     */
    #[Locked]
    public array $withCounts = [];

    /**
     * A local scope every query starts from, named without its `scope` prefix.
     *
     * Some tables hold more than one kind of row — the gallery table also keeps
     * media-library uploads — and a listing must neither count nor show the rows
     * that belong to another surface. The scope is configuration, so it is
     * `#[Locked]` like the rest: a request cannot pick which slice it sees.
     */
    #[Locked]
    public string $scope = '';

    #[Locked]
    public string $searchPlaceholder = 'Search…';

    #[Locked]
    public string $noun = 'results';

    #[Locked]
    public string $defaultSort = 'created_at';

    #[Locked]
    public string $defaultDirection = 'desc';

    #[Locked]
    public int $perPage = 20;

    // ----------------------------------------------------------- url state

    /** The free-text search term. */
    #[Url(as: 'q')]
    public string $search = '';

    /** @var array<string, mixed> Committed filter values, keyed by column. */
    #[Url(as: 'filter')]
    public array $filters = [];

    /** @var array<int, string> Which filter chips are on show. */
    #[Url(as: 'cols')]
    public array $active = [];

    /** The sorted column, empty for the page's default. */
    #[Url]
    public string $sort = '';

    /** `asc` or `desc`. */
    #[Url]
    public string $direction = '';

    // ----------------------------------------------------------- transient

    /** Which filter's popover is open, empty for none. */
    public string $panel = '';

    /** Whether the "filter by any column" menu is open. */
    public bool $moreOpen = false;

    /** The text typed into an open picker's option search box. */
    public string $optionSearch = '';

    /** @var array<string, mixed> Staged values for the open popover. */
    public array $draft = [];

    /** @var array<string, array<string, int>> Option counts for an open picker. */
    public array $counts = [];

    // ------------------------------------------------------------- per-request

    /** @var array<string, Column>|null */
    private ?array $columnsCache = null;

    private ?LengthAwarePaginator $recordsCache = null;

    private ?int $totalCountCache = null;

    /**
     * Configure the table from its tag.
     *
     * @param class-string<Model>                         $model
     * @param array<string, string>                       $labels
     * @param array<int, string>                          $searchable
     * @param array<string, array<string, string>|string> $selects
     * @param array<int, string>                          $optional
     * @param array<int, string>                          $eagerLoad
     * @param array<int, string>                          $hidden
     * @param array<int, string>                          $withCounts
     * @param string                                      $scope      A local scope name, without its `scope` prefix.
     */
    public function mount(
        string $model,
        string $view,
        string $ability = '',
        array $labels = [],
        array $searchable = [],
        array $selects = [],
        array $optional = [],
        array $eagerLoad = [],
        array $hidden = [],
        array $withCounts = [],
        string $scope = '',
        string $noun = 'results',
        string $searchPlaceholder = 'Search…',
        string $defaultSort = 'created_at',
        string $defaultDirection = 'desc',
        int $perPage = 20,
    ): void {
        $this->model = $model;
        $this->view = $view;
        $this->ability = $ability;
        $this->labels = $labels;
        $this->searchable = $searchable;
        $this->selects = $selects;
        $this->optional = $optional;
        $this->eagerLoad = $eagerLoad;
        $this->hidden = $hidden;
        $this->withCounts = $withCounts;
        $this->scope = $scope;
        $this->noun = $noun;
        $this->searchPlaceholder = $searchPlaceholder;
        $this->defaultSort = $defaultSort;
        $this->defaultDirection = $defaultDirection;
        $this->perPage = max(self::MIN_PER_PAGE, min(self::MAX_PER_PAGE, $perPage));

        $this->guard();
        $this->pruneState();

        if (! request()->has('cols')) {
            $this->active = array_values(array_diff(array_keys($this->selects), $this->optional));
        }
    }

    /**
     * Re-check authorisation on every request, not just the first render.
     *
     * The component answers on Livewire's own endpoint, which sits outside the
     * route middleware that guards the page, so it has to defend itself.
     */
    public function boot(): void
    {
        $this->guard();
    }

    /**
     * Abort unless the reader holds the ability this table requires.
     */
    private function guard(): void
    {
        if ($this->ability !== '') {
            abort_unless(Gate::allows($this->ability), 403);
        }

        abort_unless(
            $this->model !== '' && class_exists($this->model) && is_subclass_of($this->model, Model::class),
            500,
        );
    }

    // -------------------------------------------------------------- columns

    /**
     * Every column this table can be filtered by.
     *
     * Memoised by hand rather than with `#[Computed]`: that attribute only
     * caches when the value is read as a property, so calling
     * `$this->columns()` — which is what the rest of this class does — would
     * re-introspect the schema on every call. It was doing that eleven times
     * per render before this was measured.
     *
     * @return array<string, Column>
     */
    public function columns(): array
    {
        return $this->columnsCache ??= (new TableSchema)->for($this->model, [
            'labels' => $this->labels,
            'searchable' => $this->searchable,
            'selects' => $this->selects,
            'hidden' => $this->hidden,
        ]);
    }

    /**
     * The columns whose chips are currently on show.
     *
     * @return array<int, Column>
     */
    public function activeColumns(): array
    {
        $columns = $this->columns();

        return array_values(array_filter(
            array_map(fn (string $name): ?Column => $columns[$name] ?? null, $this->active),
        ));
    }

    /**
     * The columns not yet on show — the "filter by any column" menu.
     *
     * @return array<int, Column>
     */
    public function availableColumns(): array
    {
        return array_values(array_filter(
            $this->columns(),
            fn (Column $column): bool => ! in_array($column->name, $this->active, true),
        ));
    }

    // -------------------------------------------------------------- records

    /**
     * The query every read starts from: the model, its scope and its eager loads.
     *
     * Both the rows and the total count come through here, so a scoped table
     * reports "4 of 40" against its own slice rather than against the whole
     * physical table.
     */
    private function baseQuery(): Builder
    {
        /** @var Model $model */
        $model = $this->model;

        $query = $model::query();

        if ($this->scope !== '' && method_exists($model, 'scope'.Str::studly($this->scope))) {
            $query->{$this->scope}();
        }

        if ($this->eagerLoad !== []) {
            $query->with($this->eagerLoad);
        }

        if ($this->withCounts !== []) {
            $query->withCount($this->withCounts);
        }

        return $query;
    }

    /**
     * The current page of records.
     */
    public function records(): LengthAwarePaginator
    {
        if ($this->recordsCache instanceof LengthAwarePaginator) {
            return $this->recordsCache;
        }

        $query = $this->baseQuery();

        (new FilterApplier)->apply(
            $query,
            $this->columns(),
            $this->search,
            $this->filters,
            $this->sortColumn(),
            $this->sortDirection(),
        );

        return $this->recordsCache = $query->paginate($this->perPage);
    }

    /**
     * How many records exist before any filter is applied.
     */
    public function totalCount(): int
    {
        return $this->totalCountCache ??= $this->baseQuery()->count();
    }

    /**
     * The line beside the search box: "5 of 40 quotes", or just "40 quotes".
     */
    public function summary(): string
    {
        $shown = $this->records()->total();
        $total = $this->totalCount();

        return ($shown !== $total
            ? number_format($shown).' of '.number_format($total)
            : number_format($total)).' '.$this->noun;
    }

    /**
     * Whether anything is narrowing the table right now.
     */
    public function hasActive(): bool
    {
        return $this->search !== '' || $this->filters !== [];
    }

    // ------------------------------------------------------------- ordering

    /**
     * The column the table is ordered by.
     */
    public function sortColumn(): string
    {
        $columns = $this->columns();

        if ($this->sort !== '' && isset($columns[$this->sort])) {
            return $this->sort;
        }

        return $this->defaultSort;
    }

    /**
     * The direction the table is ordered in.
     */
    public function sortDirection(): string
    {
        if ($this->sort !== '' && isset($this->columns()[$this->sort])) {
            return $this->direction === 'asc' ? 'asc' : 'desc';
        }

        return $this->defaultDirection === 'asc' ? 'asc' : 'desc';
    }

    /**
     * Order by a column, flipping direction when it is already the sort.
     */
    public function sortBy(string $column): void
    {
        if (! isset($this->columns()[$column])) {
            return;
        }

        if ($this->sortColumn() === $column) {
            $this->direction = $this->sortDirection() === 'asc' ? 'desc' : 'asc';
            $this->sort = $column;

            return;
        }

        $this->sort = $column;
        $this->direction = 'asc';
    }

    // -------------------------------------------------------------- filters

    /**
     * Open a filter's popover, staging its current value for editing.
     */
    public function openPanel(string $name): void
    {
        $column = $this->columns()[$name] ?? null;

        if (! $column instanceof Column) {
            return;
        }

        $this->panel = $this->panel === $name ? '' : $name;
        $this->moreOpen = false;
        $this->optionSearch = '';
        $this->draft[$name] = $this->filters[$name] ?? $this->emptyValue($column);

        if ($column->control === FilterControl::Select) {
            $this->counts[$name] = $this->countsFor($column);
        }
    }

    /**
     * Open or close the "filter by any column" menu.
     */
    public function toggleMore(): void
    {
        $this->moreOpen = ! $this->moreOpen;
        $this->panel = '';
    }

    /**
     * The options of a picker that match what has been typed into it.
     *
     * @return array<int, array{value: string, label: string}>
     */
    public function visibleOptions(Column $column): array
    {
        $term = mb_strtolower(trim($this->optionSearch));

        if ($term === '') {
            return $column->options;
        }

        return array_values(array_filter(
            $column->options,
            static fn (array $option): bool => str_contains(mb_strtolower($option['label']), $term),
        ));
    }

    /**
     * Close the open popover without applying anything.
     */
    public function closePanel(): void
    {
        $this->panel = '';
        $this->moreOpen = false;
        $this->optionSearch = '';
    }

    /**
     * Close whatever is open, from a click anywhere else on the page.
     */
    public function dismiss(): void
    {
        $this->closePanel();
    }

    /**
     * Stage or unstage one value in an open picker.
     */
    public function toggleOption(string $name, string $value): void
    {
        $column = $this->columns()[$name] ?? null;

        if (! $column instanceof Column || $column->control !== FilterControl::Select) {
            return;
        }

        if (! in_array($value, $column->allowedValues(), true)) {
            return;
        }

        $current = $this->draft[$name] ?? [];
        $current = is_array($current) ? $current : [$current];

        $this->draft[$name] = in_array($value, $current, true)
            ? array_values(array_diff($current, [$value]))
            : [...$current, $value];
    }

    /**
     * Empty the staged value of an open filter.
     */
    public function clearDraft(string $name): void
    {
        $column = $this->columns()[$name] ?? null;

        if (! $column instanceof Column) {
            return;
        }

        $this->draft[$name] = $this->emptyValue($column);
    }

    /**
     * Commit the staged value and re-query.
     */
    public function applyFilter(string $name): void
    {
        $column = $this->columns()[$name] ?? null;

        if (! $column instanceof Column) {
            return;
        }

        $value = $this->draft[$name] ?? null;

        if ($this->isEmptyValue($column, $value)) {
            unset($this->filters[$name]);
        } else {
            $this->filters[$name] = $value;
        }

        $this->panel = '';
        $this->resetPage();
    }

    /**
     * Put a column's chip on show and open it.
     */
    public function addFilter(string $name): void
    {
        if (! isset($this->columns()[$name])) {
            return;
        }

        if (! in_array($name, $this->active, true)) {
            $this->active[] = $name;
        }

        $this->panel = '';
        $this->openPanel($name);
    }

    /**
     * Drop a column's chip and whatever it was filtering by.
     */
    public function removeFilter(string $name): void
    {
        unset($this->filters[$name], $this->draft[$name], $this->counts[$name]);

        $this->active = array_values(array_diff($this->active, [$name]));
        $this->panel = '';

        $this->resetPage();
    }

    /**
     * Clear the search box and every filter at once.
     */
    public function clearAll(): void
    {
        $this->search = '';
        $this->filters = [];
        $this->draft = [];
        $this->counts = [];
        $this->panel = '';
        $this->moreOpen = false;
        $this->optionSearch = '';
        $this->active = array_values(array_diff(array_keys($this->selects), $this->optional));

        $this->resetPage();
    }

    /**
     * Clear only the search term.
     */
    public function clearSearch(): void
    {
        $this->search = '';

        $this->resetPage();
    }

    /**
     * A new search term always starts at page one.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * A changed filter always starts at page one.
     */
    public function updatedFilters(): void
    {
        $this->resetPage();
    }

    // ---------------------------------------------------------------- state

    /**
     * Drop URL-borne state that names columns this table does not describe.
     *
     * A hand-edited query string must not be able to widen the query, and a
     * link to a column that has since been dropped must not break the page.
     */
    private function pruneState(): void
    {
        $columns = $this->columns();

        $this->active = array_values(array_filter(
            $this->active,
            static fn ($name): bool => is_string($name) && isset($columns[$name]),
        ));

        $filters = [];

        foreach ($this->filters as $name => $value) {
            if (is_string($name) && isset($columns[$name])) {
                $filters[$name] = $value;
            }
        }

        $this->filters = $filters;

        if ($this->sort !== '' && ! isset($columns[$this->sort])) {
            $this->sort = '';
            $this->direction = '';
        }
    }

    /**
     * The value an untouched filter of this kind holds.
     *
     * @return array<string, string>|string
     */
    private function emptyValue(Column $column): array|string
    {
        return match ($column->control) {
            FilterControl::Date => ['from' => '', 'to' => ''],
            FilterControl::Number => ['min' => '', 'max' => ''],
            FilterControl::Text, FilterControl::Boolean => '',
            default => [],
        };
    }

    /**
     * What a chip says once it is holding a value.
     *
     * Returns an empty string when the filter is set to nothing, which is what
     * the chip uses to decide between "Status" and "Status · Pending".
     */
    public function chipValue(Column $column): string
    {
        $value = $this->filters[$column->name] ?? null;

        if ($value === null || $value === '' || $value === []) {
            return '';
        }

        if ($column->control === FilterControl::Boolean) {
            // A yes/no chip is written to the query string as a one-item array,
            // the same shape every other chip uses.
            $value = $this->firstScalar($value);

            return $value === null || $value === ''
                ? ''
                : (filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 'Yes' : 'No');
        }

        if (is_array($value)) {
            if (isset($value['from']) || isset($value['to'])) {
                return $this->rangeLabel($value['from'] ?? '', $value['to'] ?? '');
            }

            if (isset($value['min']) || isset($value['max'])) {
                return $this->rangeLabel($value['min'] ?? '', $value['max'] ?? '');
            }

            $labels = array_map(
                static fn ($item): string => $column->labelFor((string) $item),
                array_filter($value, static fn ($item): bool => is_scalar($item)),
            );

            return implode(', ', $labels);
        }

        return (string) $value;
    }

    /**
     * The first usable scalar in a value that may be an array or a scalar.
     *
     * @param mixed $value
     */
    private function firstScalar($value): ?string
    {
        if (is_array($value)) {
            $value = array_values(array_filter(
                $value,
                static fn ($item): bool => is_scalar($item) && $item !== '',
            ))[0] ?? null;
        }

        return is_scalar($value) ? (string) $value : null;
    }

    /**
     * Render a from/to pair as a single readable phrase.
     *
     * @param mixed $from
     * @param mixed $to
     */
    private function rangeLabel($from, $to): string
    {
        $from = is_scalar($from) ? (string) $from : '';
        $to = is_scalar($to) ? (string) $to : '';

        return match (true) {
            $from !== '' && $to !== '' => $from.' – '.$to,
            $from !== '' => 'from '.$from,
            $to !== '' => 'up to '.$to,
            default => '',
        };
    }

    /**
     * Whether a staged value means "no filter".
     *
     * @param mixed $value
     */
    private function isEmptyValue(Column $column, $value): bool
    {
        if ($value === null || $value === '') {
            return true;
        }

        if (! is_array($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (is_array($item) ? array_filter($item, static fn ($part): bool => $part !== '' && $part !== null) !== [] : $item !== '' && $item !== null) {
                return false;
            }
        }

        return true;
    }

    /**
     * How many records each option of a picker holds, ignoring the filters.
     *
     * Counts are read only when a picker is opened: they are a hint about the
     * data, not something the table needs in order to render.
     *
     * @return array<string, int>
     */
    private function countsFor(Column $column): array
    {
        /** @var Model $model */
        $model = $this->model;

        $rows = $model::query()
            ->selectRaw($column->name.' as bucket, COUNT(*) as aggregate')
            ->groupBy($column->name)
            ->pluck('aggregate', 'bucket');

        $counts = [];

        foreach ($rows as $bucket => $aggregate) {
            $counts[(string) $bucket] = (int) $aggregate;
        }

        return $counts;
    }

    /**
     * Render the bar, the rows and the pagination as one component.
     */
    public function render(): View
    {
        return view('livewire.admin.record-table', [
            'records' => $this->records(),
        ]);
    }
}
