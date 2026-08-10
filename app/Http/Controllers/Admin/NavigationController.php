<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NavigationItemRequest;
use App\Models\NavigationItem;
use App\Models\NavigationMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NavigationController extends Controller
{
    public function index(): View
    {
        $menus = NavigationMenu::with(['rootItems.children'])->orderBy('menu_location')->get();

        return view('admin.navigation.index', ['menus' => $menus]);
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'menu_location' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9_]+$/', 'unique:navigation_menus,menu_location'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        NavigationMenu::create($validated);

        return back()->with('success', 'Menu created.');
    }

    public function destroyMenu(NavigationMenu $menu): RedirectResponse
    {
        $menu->delete();

        return redirect()->route('admin.navigation.index')->with('success', 'Menu deleted.');
    }

    public function storeItem(NavigationItemRequest $request, NavigationMenu $menu): RedirectResponse
    {
        $menu->items()->create($request->validated());

        return back()->with('success', 'Menu item added.');
    }

    public function editItem(NavigationItem $item): View
    {
        return view('admin.navigation.edit-item', [
            'item' => $item,
            'parentOptions' => $this->parentOptions($item),
        ]);
    }

    public function updateItem(NavigationItemRequest $request, NavigationItem $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('admin.navigation.index')->with('success', 'Menu item updated.');
    }

    public function destroyItem(NavigationItem $item): RedirectResponse
    {
        $item->delete();

        return back()->with('success', 'Menu item removed.');
    }

    /**
     * Swap weights with the adjacent sibling (same menu + same parent).
     */
    public function moveItem(NavigationItem $item, string $direction): RedirectResponse
    {
        $isUp = $direction === 'up';

        $neighbour = NavigationItem::where('navigation_menu_id', $item->navigation_menu_id)
            ->where('parent_id', $item->parent_id)
            ->where('id', '!=', $item->id)
            ->where('priority_weight', $isUp ? '<=' : '>=', $item->priority_weight)
            ->orderBy('priority_weight', $isUp ? 'desc' : 'asc')
            ->first();

        if ($neighbour) {
            [$item->priority_weight, $neighbour->priority_weight] = [$neighbour->priority_weight, $item->priority_weight];
            $item->save();
            $neighbour->save();
        }

        return back();
    }

    /**
     * Top-level items in the same menu, offered as parent options (excluding
     * the item itself). An item can only nest one level deep.
     *
     * @return array<int, string>
     */
    private function parentOptions(NavigationItem $item): array
    {
        return NavigationItem::where('navigation_menu_id', $item->navigation_menu_id)
            ->whereNull('parent_id')
            ->whereKeyNot($item->getKey())
            ->orderBy('priority_weight')
            ->pluck('title', 'id')
            ->all();
    }
}
