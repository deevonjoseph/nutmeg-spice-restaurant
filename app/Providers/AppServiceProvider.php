<?php

namespace App\Providers;

use App\Models\Message;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The unread count shared with the layout and the dashboard views.
     *
     * It is asked for once per request, not once per view, because the nav
     * badge and the inbox heading both read it.
     */
    private ?int $unreadCount = null;

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // The site uses Bootstrap, so pagination is rendered with its markup
        // rather than the default Tailwind template.
        Paginator::useBootstrapFive();

        // The nav badge and the dashboard read the unread count. Guests and
        // members never see either, so they get a plain zero and the database
        // is only asked for people who work in the restaurant.
        View::composer(['layouts.app', 'admin.*', 'staff.*'], function ($view): void {
            $user = auth()->user();

            $view->with('unreadCount', $user && $user->isStaff()
                ? ($this->unreadCount ??= Message::where('is_read', false)->count())
                : 0);
        });
    }
}
