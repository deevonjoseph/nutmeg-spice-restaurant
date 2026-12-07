<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

/**
 * The menu, read from the database.
 *
 * Categories are eager loaded with their dishes so the page runs in two
 * queries rather than one per section.
 */
class MenuController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->with(['menuItems' => fn ($query) => $query->where('is_available', true)])
            ->orderBy('position')
            ->get();

        return view('pages.menu', [
            'categories' => $categories,
        ]);
    }
}
