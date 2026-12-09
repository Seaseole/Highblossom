<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['page_id', 'block_type', 'block_data', 'sort_order'])]
/**
 * One ordered block inside a CMS page body.
 * Maps to the `page_blocks` database table.
 *
 * `block_type` names a block registered in the ContentBlocks package, so the
 * page system renders through the same registry the blog and About Us page use
 * rather than duplicating any block markup.
 */
final class PageBlock extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'block_data' => 'array',
            'sort_order' => 'integer',
        ];
    }

    /**
     * The page this block belongs to.
     *
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Present the block in the shape the block renderer and builder both expect.
     *
     * @return array{type: string, attributes: array<string, mixed>}
     */
    public function toBlock(): array
    {
        return [
            'type' => $this->block_type,
            'attributes' => $this->block_data ?? [],
        ];
    }
}
