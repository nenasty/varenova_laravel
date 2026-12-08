<?php
//настройка прав через гейт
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

//настраиваем правила доступа, которые Laravel будет использовать при проверке прав
//модератору разрешаются все действия, проверяемые через Gate, включая работу с чужими комментариями
    public function boot(): void
    {
        Gate::before(function (User $user, string $ability) {
            if ($user->role?->name === 'moderator') {
                return true;
            }

            return null;
        });
//создается правило
        Gate::define('manage-comments', function (User $user, Comment $comment) {
            if ($comment->user_id === $user->id) {
                return true;
            }

            return Response::deny(
                'Редактировать и удалять можно только свои комментарии.'
            );
        });

        Gate::define('moderate-comments', function (User $user) {
            return $user->role?->name === 'moderator'
                ? true
                : Response::deny('Модерация комментариев доступна только модератору.');
        });
    }
}
