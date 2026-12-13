<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * The "86" board.
 *
 * When the kitchen runs out of a dish, a colleague takes it off the menu in
 * one press. The public menu reads the same is_available flag, so the change
 * is live the next time a guest opens it — and an accidental press is one
 * press away from being undone.
 */
class MenuController extends Controller
{
    public function index(): View
    {
        return view('staff.menu.index', [
            'categories' => Category::withCount('menuItems')->orderBy('position')->get(),
            'items' => MenuItem::with('category')->orderBy('position')->orderBy('name')->get(),
        ]);
    }

    /**
     * Flip a dish between "on the menu" and "86".
     */
    public function toggle(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        return back()->with(
            'status',
            $menuItem->is_available
                ? $menuItem->name.' is back on the menu.'
                : $menuItem->name.' is marked 86 — taken off the menu until it is back.',
        );
    }
}
