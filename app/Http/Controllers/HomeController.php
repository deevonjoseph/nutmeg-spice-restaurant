<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\View\View;

/**
 * The landing page.
 *
 * Reads three dishes from the database so the home page is never out of
 * step with the menu: if a dish is taken off the menu in the dashboard it
 * disappears from here on the next request.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        $featured = MenuItem::query()
            ->where('is_available', true)
            ->with('category')
            ->orderBy('position')
            ->limit(3)
            ->get();

        return view('pages.home', [
            'featured' => $featured,
        ]);
    }
}
