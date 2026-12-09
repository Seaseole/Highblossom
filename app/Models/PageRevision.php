<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['page_id', 'snapshot', 'created_by'])]
/**
 * An immutable snapshot of a page and its blocks, taken before an update.
 * Maps to the `page_revisions` database table.
 *
 * The snapshot is a full copy rather than a diff: pages are small, and a full
 * copy means a rollback never has to replay a chain of patches that may have
 * been taken against a schema or block set that no longer exists.
 */
final class PageRevision extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'snapshot' => 'array',
        ];
    }

    /**
     * The page this revision belongs to.
     *
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * The user who saved the page after this snapshot was taken.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * A short human label for the revision, used in the admin history list.
     */
    public function label(): string
    {
        return $this->created_at?->format('j M Y, H:i') ?? 'Unknown';
    }
}
