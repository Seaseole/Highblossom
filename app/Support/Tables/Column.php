<?php

declare(strict_types=1);

namespace App\Support\Tables;

/**
 * One filterable column of a record table.
 *
 * Instances are built by {@see TableSchema} from the real database columns, so
 * a table gains a filter the moment a migration adds a column — no page has to
 * be edited to keep up.
 */
final readonly class Column
{
    /**
     * @param string                                          $name       The database column name.
     * @param string                                          $label      Human label, from a declaration or the column name.
     * @param FilterControl                                   $control    Which filter control this column wears.
     * @param bool                                            $searchable Whether the free-text search box covers it.
     * @param array<int, array{value: string, label: string}> $options    Values for a select, in display order.
     * @param string|null                                     $relation   Relation used to label a foreign key, if any.
     * @param string                                          $type       The database type name, kept for diagnostics.
     */
    public function __construct(
        public string $name,
        public string $label,
        public FilterControl $control,
        public bool $searchable = false,
        public array $options = [],
        public ?string $relation = null,
        public string $type = 'string',
    ) {}

    /**
     * Whether the column can appear in the "filter by any column" menu.
     *
     * Everything discovered from the schema can be filtered; only the hidden
     * columns (secrets, primary keys, soft-delete stamps) never reach here.
     */
    public function filterable(): bool
    {
        return true;
    }

    /**
     * The values this column accepts, used to reject anything else.
     *
     * @return array<int, string>
     */
    public function allowedValues(): array
    {
        return array_map(static fn (array $option): string => $option['value'], $this->options);
    }

    /**
     * The display label for a stored value, falling back to the value itself.
     */
    public function labelFor(string $value): string
    {
        foreach ($this->options as $option) {
            if ($option['value'] === $value) {
                return $option['label'];
            }
        }

        return $value;
    }
}
