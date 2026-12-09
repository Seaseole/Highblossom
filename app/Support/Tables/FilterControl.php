<?php

declare(strict_types=1);

namespace App\Support\Tables;

/**
 * The control a column's filter wears.
 *
 * Derived from the database type, then overridden by whatever the page
 * declares — a `status` varchar is a picker because the page says which
 * values exist, while an undeclared varchar is a text box because guessing
 * its vocabulary would mean a query per column on every render.
 */
enum FilterControl: string
{
    /** A contains-match text box. */
    case Text = 'text';

    /** A multi-select of known values, either declared or read from a relation. */
    case Select = 'select';

    /** A yes/no pair over a boolean column. */
    case Boolean = 'boolean';

    /** A from/to pair over a date or timestamp column. */
    case Date = 'date';

    /** A min/max pair over a numeric column. */
    case Number = 'number';

    /**
     * Whether this control stages its value before applying it.
     *
     * Pickers and ranges are staged in `$draft` so a reader can tick four
     * statuses and apply them once; text boxes and booleans commit as typed.
     */
    public function isStaged(): bool
    {
        return in_array($this, [self::Select, self::Date, self::Number], true);
    }
}
