<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NavigationItemRequest;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use App\Models\Page;
use App\Services\NavigationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manage the frontend menus: create a menu, then order, nest and retarget items.
 *
 * Controllers stay thin — ordering and the page-or-URL rule live in
 * NavigationService so the same behaviour is available to any future surface.
 */
final class NavigationController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly NavigationService $navigation) {}

    /**
     * List every menu with its item count.
     */
    public function index(): View
    {
        $menus = NavigationMenu::query()
            ->withCount('items')
            ->orderBy('label')
            ->get();

        return view('admin.navigation.index', compact('menus'));
    }

    /**
     * Create a menu.
     */
    public function storeMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:64', 'alpha_dash', 'unique:navigation_menus,name'],
            'label' => ['required', 'string', 'max:120'],
        ]);

        $menu = $this->navigation->createMenu($validated['name'], $validated['label']);

        return redirect()
            ->route('admin.navigation.edit', $menu)
            ->with('success', 'Menu created. Add the links it should show.');
    }

    /**
     * Delete a menu and its items.
     */
    public function destroyMenu(NavigationMenu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()
            ->route('admin.navigation.index')
            ->with('success', 'Menu deleted.');
    }

    /**
     * Edit a menu: its items in order, plus the form for adding another.
     */
    public function edit(NavigationMenu $menu): View
    {
        $items = $menu->items()->with(['page', 'children'])->get();

        return view('admin.navigation.edit', [
            'menu' => $menu,
            'roots' => $items->whereNull('parent_id')->values(),
            'children' => $items->whereNotNull('parent_id')->groupBy('parent_id'),
            'pages' => Page::query()->orderBy('title')->get(['id', 'title', 'status']),
            'itemCount' => $items->count(),
        ]);
    }

    /**
     * Append an item to a menu.
     */
    public function storeItem(NavigationItemRequest $request, NavigationMenu $menu): RedirectResponse
    {
        $this->navigation->createItem($menu, $request->itemAttributes());

        return redirect()
            ->route('admin.navigation.edit', $menu)
            ->with('success', 'Link added.');
    }

    /**
     * Update an item's label, destination, parent or visibility.
     */
    public function updateItem(NavigationItemRequest $request, NavigationItem $item): RedirectResponse
    {
        $this->navigation->updateItem($item, $request->itemAttributes());

        return redirect()
            ->route('admin.navigation.edit', $item->menu_id)
            ->with('success', 'Link updated.');
    }

    /**
     * Remove an item, and with it any children nested under it.
     */
    public function destroyItem(NavigationItem $item): RedirectResponse
    {
        $menuId = $item->menu_id;
        $this->navigation->deleteItem($item);

        return redirect()
            ->route('admin.navigation.edit', $menuId)
            ->with('success', 'Link removed.');
    }

    /**
     * Move an item one place up or down among its siblings.
     */
    public function moveItem(Request $request, NavigationItem $item): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        $this->navigation->move($item, $validated['direction']);

        return redirect()
            ->route('admin.navigation.edit', $item->menu_id)
            ->with('success', 'Order updated.');
    }
}
