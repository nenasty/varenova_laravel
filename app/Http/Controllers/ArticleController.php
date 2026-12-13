<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\User;
use App\Notifications\NewArticleNotification;
use Illuminate\Support\Facades\Notification;
use App\Events\ArticleCreated;
use App\Jobs\VeryLongJob;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;

class ArticleController extends Controller
{

    public function index()
    {
        // ЛР13 — номер текущей страницы
        $page = max(1, (int) request()->query('page', 1));

        // Кешируем данные статей и пагинации в виде массива
        $cached = Cache::remember(
            'articles_page_' . $page,
            600,
            function () {
                $paginator = Article::paginate(5);

                return [
                    'data' => $paginator->getCollection()
                        ->map(fn ($article) => $article->getAttributes())
                        ->all(),
                    'total' => $paginator->total(),
                ];
            }
        );

        // Восстанавливаем модели статей
        $items = Article::hydrate($cached['data']);

        // Восстанавливаем пагинацию
        $articles = new LengthAwarePaginator(
            $items,
            $cached['total'],
            5,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'pageName' => 'page',
            ]
        );

        return view('articles.index', compact('articles'));
    }


    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Article::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        $oldTotalPages = (int) ceil(Article::count() / 5);
        $article = Article::create($data);


        // ЛР13 — очищаем кеш всех страниц пагинации
        $newTotalPages = (int) ceil(Article::count() / 5);

        for ($page = 1; $page <= max($oldTotalPages, $newTotalPages); $page++) {
            Cache::forget('articles_page_' . $page);
        }

        // ЛР10
        VeryLongJob::dispatch($article);

        // ЛР11
        ArticleCreated::dispatch($article);

        // ЛР12
        $readers = User::whereHas('role', function ($query) {
            $query->where('name', 'reader');
        })->get();

        Notification::send(
            $readers,
            new NewArticleNotification($article)
        );

        return redirect()->route('articles.index');
    }


    public function show(Article $article)
    {
        // ЛР13 — кеширование статьи с одобренными комментариями
        $cached = Cache::rememberForever(
            'article_' . $article->id,
            function () use ($article) {
                $article->load([
                    'comments' => function ($query) {
                        $query->where('is_approved', true);
                    },
                    'comments.user'
                ]);

                return [
                    'article' => $article->getAttributes(),
                    'comments' => $article->comments
                        ->map(function ($comment) {
                            return [
                                'attributes' => $comment->getAttributes(),
                                'user' => $comment->user?->getAttributes(),
                            ];
                        })
                        ->all(),
                ];
            }
        );

        // Восстанавливаем модель статьи
        $article = Article::hydrate([
            $cached['article']
        ])->first();

        // Восстанавливаем комментарии и их авторов
        $comments = Comment::hydrate(
            array_column($cached['comments'], 'attributes')
        );

        foreach ($comments as $index => $comment) {
            $userData = $cached['comments'][$index]['user'];

            $comment->setRelation(
                'user',
                $userData
                    ? User::hydrate([$userData])->first()
                    : null
            );
        }

        $article->setRelation('comments', $comments);

        return view('articles.show', compact('article'));
    }


    public function edit(Article $article)
    {
        Gate::authorize('update', $article);

        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        Gate::authorize('update', $article);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article->update($data);

        // ЛР13 — очистка кеша после изменения статьи
        Cache::flush();

        return redirect()->route('articles.index', [
            'page' => max(1, (int) $request->input('page', 1))
        ]);
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        // ЛР13 — очистка кеша после удаления статьи
        Cache::flush();

        return redirect()->route('articles.index');
    }
}
