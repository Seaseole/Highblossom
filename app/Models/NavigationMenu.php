<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'label'])]
/**
 * A named frontend menu, addressed by its machine name.
 * Maps to the `navigation_menus` database table.
 *
 * The layout asks for a menu by name (`main`, `footer`), so renaming the label
 * never breaks a template and adding a second menu needs no schema change.
 */
final class NavigationMenu extends Model
{
    /**
     * The items that make up this menu, in display order.
     *
     * @return HasMany<NavigationItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(NavigationItem::class, 'menu_id')->orderBy('sort_order');
    }

    /**
     * Only the top-level items, each with its children eager loaded.
     *
     * @return HasMany<NavigationItem, $this>
     */
    public function rootItems(): HasMany
    {
        return $this->items()
            ->whereNull('parent_id')
            ->with(['page', 'children.page']);
    }
}
