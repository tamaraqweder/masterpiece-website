<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Notification;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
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
        View::composer('components.visitor.navbar', function ($view) {

    if (Auth::check() && Auth::user()->role === 'visitor') {

        $unreadNotifications = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $recentNotifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->limit(5)
            ->get();

        $view->with([
            'unreadNotifications' => $unreadNotifications,
            'recentNotifications' => $recentNotifications
        ]);
    }
});
    }
}
