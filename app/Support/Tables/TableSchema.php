<?php

declare(strict_types=1);

namespace App\Support\Tables;

use BackedEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Reads a model's table and describes every column it can be filtered by.
 *
 * This is what makes the table component content-aware: the columns come from
 * the database itself, so a migration that adds a column also adds a filter,
 * and no page has to be edited to keep up. A page only declares the things the
 * schema cannot know — which values a status column accepts, which relation
 * names a foreign key, which columns the search box covers.
 */
final class TableSchema
{
    /**
     * Columns that are never offered as filters.
     *
     * Primary keys, credentials and soft-delete stamps. Everything else is
     * fair game, including timestamps — "created between" is a real question.
     */
    private const HIDDEN = [
        'id',
        'password',
        'remember_token',
        'deleted_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Describe the filterable columns of a model.
     *
     * @param class-string<Model> $modelClass
     * @param  array{
     *     labels?: array<string, string>,
     *     searchable?: array<int, string>,
     *     selects?: array<string, array<string, string>|string>,
     *     hidden?: array<int, string>
     * }  $declarations
     *
     * @return array<string, Column> Keyed by column name, in table order.
     */
    public function for(string $modelClass, array $declarations = []): array
    {
        /** @var Model $model */
        $model = new $modelClass;

        $labels = $declarations['labels'] ?? [];
        $searchable = $declarations['searchable'] ?? [];
        $selects = $declarations['selects'] ?? [];
        $hidden = array_merge(self::HIDDEN, $declarations['hidden'] ?? []);

        $casts = $model->getCasts();
        $columns = [];

        foreach (Schema::connection($model->getConnectionName())->getColumns($model->getTable()) as $definition) {
            $name = $definition['name'];

            if (in_array($name, $hidden, true)) {
                continue;
            }

            $type = (string) ($definition['type_name'] ?? $definition['type'] ?? 'string');

            $columns[$name] = $this->describe(
                model: $model,
                name: $name,
                type: $type,
                cast: $casts[$name] ?? null,
                declared: $selects[$name] ?? null,
                label: $labels[$name] ?? Str::headline($name),
                searchable: in_array($name, $searchable, true),
            );
        }

        return $columns;
    }

    /**
     * Build one column description.
     *
     * The order of these checks is the precedence: an explicit declaration
     * beats an enum cast, which beats the database type. A foreign key is
     * resolved to a picker only when the model actually names the relation.
     *
     * @param array<string, string>|string|null $declared
     */
    private function describe(
        Model $model,
        string $name,
        string $type,
        ?string $cast,
        array|string|null $declared,
        string $label,
        bool $searchable,
    ): Column {
        // 1. The page said what this column is.
        if (is_array($declared)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Select,
                searchable: $searchable,
                options: $this->mapOptions($declared),
                type: $type,
            );
        }

        if (is_string($declared)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Select,
                searchable: $searchable,
                options: $this->relationOptions($model, $declared),
                relation: $declared,
                type: $type,
            );
        }

        // 2. An enum cast names its own vocabulary — no declaration needed.
        if ($cast !== null && enum_exists($cast) && is_subclass_of($cast, BackedEnum::class)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Select,
                searchable: $searchable,
                options: $this->enumOptions($cast),
                type: $type,
            );
        }

        // 3. Booleans read as yes/no, not as min/max on 0 and 1.
        if ($this->isBoolean($name, $type, $cast)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Boolean,
                searchable: $searchable,
                type: $type,
            );
        }

        // 4. Dates get a range, never a contains-match.
        if (in_array($type, ['date', 'datetime', 'timestamp', 'time'], true)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Date,
                searchable: $searchable,
                type: $type,
            );
        }

        // 5. A foreign key becomes a picker when the relation is nameable.
        $relation = $this->guessRelation($model, $name);

        if ($relation !== null) {
            $options = $this->relationOptions($model, $relation);

            if ($options !== []) {
                return new Column(
                    name: $name,
                    label: $label,
                    control: FilterControl::Select,
                    searchable: $searchable,
                    options: $options,
                    relation: $relation,
                    type: $type,
                );
            }
        }

        // 6. Numbers get a min/max pair.
        if ($this->isNumeric($type)) {
            return new Column(
                name: $name,
                label: $label,
                control: FilterControl::Number,
                searchable: $searchable,
                type: $type,
            );
        }

        return new Column(
            name: $name,
            label: $label,
            control: FilterControl::Text,
            searchable: $searchable,
            type: $type,
        );
    }

    /**
     * Turn a `value => label` map into the option list the UI expects.
     *
     * @param array<string, string> $options
     *
     * @return array<int, array{value: string, label: string}>
     */
    private function mapOptions(array $options): array
    {
        $mapped = [];

        foreach ($options as $value => $optionLabel) {
            $mapped[] = ['value' => (string) $value, 'label' => (string) $optionLabel];
        }

        return $mapped;
    }

    /**
     * Read the vocabulary off a backed enum, preferring its own label method.
     *
     * @param class-string<BackedEnum> $enum
     *
     * @return array<int, array{value: string, label: string}>
     */
    private function enumOptions(string $enum): array
    {
        $options = [];

        foreach ($enum::cases() as $case) {
            $options[] = [
                'value' => (string) $case->value,
                'label' => method_exists($case, 'label')
                    ? (string) $case->label()
                    : Str::headline((string) $case->value),
            ];
        }

        return $options;
    }

    /**
     * Load a relation's rows as pickable options.
     *
     * Only relations to a model with a `name` column can be labelled; anything
     * else falls through to a numeric filter rather than showing bare ids.
     *
     * @return array<int, array{value: string, label: string}>
     */
    private function relationOptions(Model $model, string $relation): array
    {
        if (! method_exists($model, $relation)) {
            return [];
        }

        try {
            $definition = $model->{$relation}();
        } catch (\Throwable) {
            // A name that collides with a model method that is not a relation
            // (`created` is an Eloquent event hook, `getKey` a plain accessor)
            // cannot describe options; fall through to a numeric filter.
            return [];
        }

        if (! $definition instanceof Relation) {
            return [];
        }

        $related = $definition->getRelated();

        if (! $this->hasColumn($related, 'name')) {
            return [];
        }

        return $related->query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Model $row): array => [
                'value' => (string) $row->getKey(),
                'label' => (string) $row->getAttribute('name'),
            ])
            ->all();
    }

    /**
     * Whether a related model carries a given column.
     */
    private function hasColumn(Model $model, string $column): bool
    {
        return Schema::connection($model->getConnectionName())
            ->hasColumn($model->getTable(), $column);
    }

    /**
     * Name the relation behind a foreign key, when the model has one.
     *
     * `glass_type_id` becomes `glassType`; `created_by` becomes `createdBy`.
     * A method that exists but is not a relation is not a candidate — `created`
     * and `updated` are Eloquent's own event hooks, and `created_by` would
     * otherwise resolve to one of them.
     */
    private function guessRelation(Model $model, string $name): ?string
    {
        foreach (['_id', '_by'] as $suffix) {
            if (! str_ends_with($name, $suffix)) {
                continue;
            }

            $candidate = Str::camel(Str::beforeLast($name, $suffix));

            if ($candidate === '' || ! method_exists($model, $candidate)) {
                continue;
            }

            $method = new \ReflectionMethod($model, $candidate);

            if ($method->isStatic() || $method->getNumberOfRequiredParameters() > 0) {
                continue;
            }

            return $candidate;
        }

        return null;
    }

    /**
     * Whether the column holds a yes/no rather than a number.
     */
    private function isBoolean(string $name, string $type, ?string $cast): bool
    {
        if ($cast === 'boolean' || $type === 'boolean') {
            return true;
        }

        if ($type !== 'tinyint') {
            return false;
        }

        foreach (['is_', 'has_', 'can_', 'allow', 'prefers_'] as $prefix) {
            if (str_starts_with($name, $prefix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether the column is numeric.
     */
    private function isNumeric(string $type): bool
    {
        return in_array($type, [
            'int', 'integer', 'bigint', 'smallint', 'mediumint', 'tinyint',
            'decimal', 'numeric', 'float', 'double', 'real',
        ], true);
    }
}
