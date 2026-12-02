<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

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
        Gate::before(function (User $user, string $ability) {
            if ($user->role?->name === 'moderator') {
                return true;
            }

        Gate::define('manage-comments', function (User $user) {
            return \Illuminate\Auth\Access\Response::deny(
                'Редактировать и удалять комментарии может только модератор.'
            );
        });

            return null;
        });
    }
}
