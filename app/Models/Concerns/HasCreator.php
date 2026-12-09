<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Automatically records the authenticated user who created a model.
 *
 * Models using this trait must have a nullable `created_by` foreign key.
 */
trait HasCreator
{
    /**
     * Record the authenticated user when the creator has not been supplied.
     */
    public static function bootHasCreator(): void
    {
        static::creating(function (Model $model): void {
            if ($model->getAttribute('created_by') !== null) {
                return;
            }

            $creatorId = Auth::id();

            if ($creatorId !== null) {
                $model->setAttribute('created_by', $creatorId);
            }
        });
    }

    /**
     * Get the user who created the model.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
