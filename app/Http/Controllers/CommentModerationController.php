<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;

class CommentModerationController extends Controller
{
    public function index() #показать комментарии
    {
        Gate::authorize('moderate-comments');#проверяет, имеет ли пользователь право модерировать комментарии

        $comments = Comment::where('is_approved', false)#выбирает только комментарии, которые ещё не одобрены
            ->with(['user', 'article'])
            ->latest()
            ->get();#запрос к базе данных и получает коллекцию комментариев

        return view('comments.moderation', compact('comments'));#открывает страницу модерации и передаёт туда найденные комментарии
    }

    public function approve(Comment $comment)#принять
    {
        Gate::authorize('moderate-comments');

        $comment->update(['is_approved' => true]);

        // ЛР13 — очищаем кеш статьи после одобрения комментария
        Cache::forget('article_' . $comment->article_id);

        return redirect()->route('comments.moderation');
    }

    public function reject(Comment $comment)#отклонить
    {
        Gate::authorize('moderate-comments');

        $articleId = $comment->article_id;

        $comment->delete();#удаляет комментарий из базы данных

        // ЛР13 — очищаем кеш статьи после удаления комментария
        Cache::forget('article_' . $articleId);

        return redirect()->route('comments.moderation');
    }
}
