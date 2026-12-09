<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Write-side rules for frontend menus: ordering, nesting and the page-or-URL
 * choice every item has to make.
 *
 * Ordering is kept dense per sibling group. Moving an item swaps it with its
 * neighbour rather than renumbering the whole menu, so a reorder touches two
 * rows and cannot rewrite an unrelated branch.
 */
final class NavigationService
{
    /**
     * Create a menu.
     */
    public function createMenu(string $name, string $label): NavigationMenu
    {
        return NavigationMenu::create([
            'name' => $name,
            'label' => $label,
        ]);
    }

    /**
     * Add an item to the end of its sibling group.
     *
     * @param array<string, mixed> $attributes
     */
    public function createItem(NavigationMenu $menu, array $attributes): NavigationItem
    {
        return NavigationItem::create([
            'menu_id' => $menu->getKey(),
            'parent_id' => $attributes['parent_id'] ?? null,
            'label' => $attributes['label'],
            'url' => $attributes['url'] ?? null,
            'page_id' => $attributes['page_id'] ?? null,
            'sort_order' => $this->nextSortOrder($menu, $attributes['parent_id'] ?? null),
            'is_active' => (bool) ($attributes['is_active'] ?? true),
        ]);
    }

    /**
     * Update an item, keeping exactly one destination.
     *
     * @param array<string, mixed> $attributes
     */
    public function updateItem(NavigationItem $item, array $attributes): NavigationItem
    {
        $parentId = $attributes['parent_id'] ?? null;

        // An item cannot be its own parent; that would orphan the branch.
        if ($parentId !== null && (int) $parentId === (int) $item->getKey()) {
            $parentId = null;
        }

        $item->update([
            'parent_id' => $parentId,
            'label' => $attributes['label'],
            'url' => $attributes['url'] ?? null,
            'page_id' => $attributes['page_id'] ?? null,
            'is_active' => (bool) ($attributes['is_active'] ?? false),
        ]);

        return $item;
    }

    /**
     * Delete an item and, by cascade, its children.
     */
    public function deleteItem(NavigationItem $item): void
    {
        $item->delete();
    }

    /**
     * Move an item one place up or down among its siblings.
     *
     * @param string $direction `up` or `down`.
     */
    public function move(NavigationItem $item, string $direction): void
    {
        $siblings = NavigationItem::query()
            ->where('menu_id', $item->menu_id)
            ->where('parent_id', $item->parent_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $index = $siblings->search(fn (NavigationItem $candidate): bool => $candidate->is($item));

        if ($index === false) {
            return;
        }

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if (! $siblings->has($target)) {
            return;
        }

        $neighbour = $siblings->get($target);

        DB::transaction(function () use ($item, $neighbour): void {
            $itemOrder = $item->sort_order;
            $neighbourOrder = $neighbour->sort_order;

            $item->update(['sort_order' => $neighbourOrder]);
            $neighbour->update(['sort_order' => $itemOrder]);
        });
    }

    /**
     * The top-level items of a menu, ready to render.
     *
     * @return Collection<int, NavigationItem>
     */
    public function visibleTree(NavigationMenu $menu): Collection
    {
        return $menu->rootItems()
            ->where('is_active', true)
            ->get()
            ->map(fn (NavigationItem $item): NavigationItem => $this->pruneInvisible($item))
            ->filter(fn (NavigationItem $item): bool => $item->isVisible())
            ->values();
    }

    /**
     * Drop inactive or destination-less children from a loaded item.
     */
    private function pruneInvisible(NavigationItem $item): NavigationItem
    {
        $item->setRelation(
            'children',
            $item->children
                ->filter(fn (NavigationItem $child): bool => $child->isVisible())
                ->values()
        );

        return $item;
    }

    /**
     * The next free position within a sibling group.
     */
    private function nextSortOrder(NavigationMenu $menu, mixed $parentId): int
    {
        $max = NavigationItem::query()
            ->where('menu_id', $menu->getKey())
            ->where('parent_id', $parentId)
            ->max('sort_order');

        return $max === null ? 0 : (int) $max + 1;
    }
}
