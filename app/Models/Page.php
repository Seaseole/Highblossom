<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\HasCreator;
use App\Models\Concerns\HasSeo;
use App\Models\Contracts\HasSeoInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'template', 'status', 'published_at', 'seo_metadata'])]
/**
 * A database-driven public page composed of ordered ContentBlocks.
 * Maps to the `pages` database table.
 *
 * The page itself only carries routing, template and lifecycle state; the body
 * lives in `page_blocks`, one row per block, so blocks stay addressable and can
 * be reordered without rewriting a monolithic HTML blob.
 */
final class Page extends Model implements HasSeoInterface
{
    use HasCreator;
    use HasSeo;

    /**
     * The lifecycle states a page can be in.
     *
     * @var list<string>
     */
    public const STATUSES = ['draft', 'published', 'archived'];

    /**
     * The templates the page renderer knows how to wrap around the blocks.
     *
     * @var list<string>
     */
    public const TEMPLATES = ['default', 'full-width', 'landing'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'seo_metadata' => 'array',
        ];
    }

    /**
     * The ordered blocks that make up the page body.
     *
     * @return HasMany<PageBlock, $this>
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(PageBlock::class)->orderBy('sort_order');
    }

    /**
     * The snapshots taken before each update, newest first.
     *
     * @return HasMany<PageRevision, $this>
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(PageRevision::class)->latest('id');
    }

    /**
     * Whether the page is live on the public site right now.
     */
    public function isPublished(): bool
    {
        return $this->status === 'published'
            && ($this->published_at === null || $this->published_at->isPast());
    }

    /**
     * Whether the page is published but waiting for its publish time.
     */
    public function isScheduled(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->isFuture();
    }

    /**
     * Restrict the query to pages a visitor may see.
     *
     * @param Builder<self> $query
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $query): void {
                $query->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    /**
     * Default SEO values derived from the page itself.
     *
     * @return array<string, string|null>
     */
    public function seoDefaults(): array
    {
        return [
            'meta_title' => $this->title,
            'meta_description' => null,
        ];
    }

    /**
     * Get the route name used for canonical URL generation.
     */
    protected function getRouteName(): string
    {
        return 'page.show';
    }

    /**
     * Get the route parameters used for canonical URL generation.
     *
     * @return array<string, string>
     */
    protected function getRouteParameters(): array
    {
        return ['slug' => $this->slug];
    }

    /**
     * Resolve pages by slug in URLs and route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
