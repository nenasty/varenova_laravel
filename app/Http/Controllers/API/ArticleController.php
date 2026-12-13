<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Events\ArticleCreated;
use App\Jobs\VeryLongJob;
use App\Notifications\NewArticleNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;

class ArticleController extends Controller
{
    // ЛР15 — список статей
    public function index()
    {
        $articles = Article::paginate(5);

        return response()->json($articles);
    }

    // ЛР15 — просмотр статьи с одобренными комментариями
    public function show(Article $article)
    {
        $article->load([
            'comments' => function ($query) {
                $query->where('is_approved', true);
            },
            'comments.user',
        ]);

        return response()->json($article);
    }

    // ЛР15 — создание статьи
    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $oldTotalPages = (int) ceil(Article::count() / 5);

        $article = Article::create($data);

        // ЛР13 — очистка кеша страниц новостей
        $newTotalPages = (int) ceil(Article::count() / 5);

        for ($page = 1; $page <= max($oldTotalPages, $newTotalPages); $page++) {
            Cache::forget('articles_page_' . $page);
        }

        // ЛР10 — очередь
        VeryLongJob::dispatch($article);

        // ЛР11 — Pusher
        ArticleCreated::dispatch($article);

        // ЛР12 — уведомления читателям
        $readers = User::whereHas('role', function ($query) {
            $query->where('name', 'reader');
        })->get();

        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        return response()->json([
            'message' => 'Статья создана.',
            'article' => $article,
        ], 201);
    }

    // ЛР15 — изменение статьи
    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article->update($data);

        // ЛР13 — очистка кеша
        Cache::flush();

        return response()->json([
            'message' => 'Статья обновлена.',
            'article' => $article->fresh(),
        ]);
    }

    // ЛР15 — удаление статьи
    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        // ЛР13 — очистка кеша
        Cache::flush();

        return response()->json([
            'message' => 'Статья удалена.',
        ]);
    }
}
