<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Activation behavior for models with an is_active column.
 */
trait CanBeActivated
{
    /**
     * Scope the query to active records.
     *
     * @param Builder<static> $query
     *
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope the query to inactive records.
     *
     * @param Builder<static> $query
     *
     * @return Builder<static>
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Activate the record.
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the record.
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Determine whether the record is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Toggle the record's active state.
     */
    public function toggle(): bool
    {
        return $this->update(['is_active' => ! $this->isActive()]);
    }
}
