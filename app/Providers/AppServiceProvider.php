<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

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
        Vite::useBuildDirectory('build');
        View::composer('*', function ($view) {
            $userId = Auth::id();

            if ($userId) {
                $count = CartItem::where('user_id', $userId)->sum('quantity');
            } else {
                $sessionId = session()->getId();
                $count = CartItem::where('session_id', $sessionId)->sum('quantity');
            }

            $view->with('cartCount', $count);
        });
    }
}
