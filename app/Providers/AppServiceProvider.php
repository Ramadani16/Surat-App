<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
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
        // Share data ke semua Inertia response
        Inertia::share([
            'auth' => [
                'user' => function () {
                    if (Auth::check()) {
                        return [
                            'id'         => Auth::user()->id,
                            'name'       => Auth::user()->name,
                            'email'      => Auth::user()->email,
                            'ruangan_id' => Auth::user()->ruangan_id, // ✅ ikut dikirim
                        ];
                    }
                    return null;
                },
            ],
        ]);
    }
}
