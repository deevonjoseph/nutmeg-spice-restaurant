<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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
        $today = now(config('bookings.timezone', 'America/Grenada'))->toDateString();

        return view('admin.dashboard', [
            'stats' => [
                'dishes' => MenuItem::count(),
                'available' => MenuItem::where('is_available', true)->count(),
                'unread' => Message::where('is_read', false)->count(),
                'messages' => Message::count(),
                'bookings_soon' => Booking::active()->whereDate('booking_date', '>=', $today)->count(),
                'bookings_pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            ],
            'recent' => Message::latestFirst()->take(5)->get(),
            'categories' => Category::withCount('menuItems')->orderBy('position')->get(),
            'upcomingBookings' => Booking::active()
                ->whereDate('booking_date', '>=', $today)
                ->upcomingFirst()
                ->take(4)
                ->get(),
        ]);
    }
}
