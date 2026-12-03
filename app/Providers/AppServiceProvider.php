<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            if ($user->role?->name === 'moderator') {
                return true;
            }

            return null;
        });

        Gate::define('manage-comments', function (User $user, Comment $comment) {
            if ($comment->user_id === $user->id) {
                return true;
            }

            return Response::deny(
                'Редактировать и удалять можно только свои комментарии.'
            );
        });
    }
}
