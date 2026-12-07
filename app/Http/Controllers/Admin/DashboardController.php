<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Message;
use Illuminate\View\View;

/**
 * The owner's landing page after signing in.
 *
 * It answers the three questions a small restaurant actually asks in the
 * morning: what is on the menu, has anyone written to us, and what needs
 * attention first.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'dishes' => MenuItem::count(),
                'available' => MenuItem::where('is_available', true)->count(),
                'unread' => Message::where('is_read', false)->count(),
                'messages' => Message::count(),
            ],
            'recent' => Message::latestFirst()->take(5)->get(),
            'categories' => Category::withCount('menuItems')->orderBy('position')->get(),
        ]);
    }
}
