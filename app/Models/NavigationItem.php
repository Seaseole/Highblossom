<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['menu_id', 'parent_id', 'label', 'url', 'page_id', 'sort_order', 'is_active'])]
/**
 * One entry in a navigation menu.
 * Maps to the `navigation_items` database table.
 *
 * An item links to either a CMS page or a raw URL. Resolving the page at render
 * time means a slug change updates the menu with it, and an archived page can
 * drop out of the menu without the editor editing anything twice.
 */
final class NavigationItem extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * The menu this item belongs to.
     *
     * @return BelongsTo<NavigationMenu, $this>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(NavigationMenu::class, 'menu_id');
    }

    /**
     * The parent item, when this is a nested entry.
     *
     * @return BelongsTo<NavigationItem, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * The child entries shown under this one.
     *
     * @return HasMany<NavigationItem, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * The CMS page this item points at, if any.
     *
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * The href this item should render, or null when it currently has nowhere to go.
     *
     * A page link wins only while that page is published; otherwise the explicit
     * URL is used, so a menu never ships a link to an unpublished draft.
     */
    public function href(): ?string
    {
        if ($this->page !== null && $this->page->isPublished()) {
            return route('page.show', $this->page->slug);
        }

        return $this->url;
    }

    /**
     * Whether the item should be rendered at all.
     */
    public function isVisible(): bool
    {
        return $this->is_active && $this->href() !== null;
    }
}
