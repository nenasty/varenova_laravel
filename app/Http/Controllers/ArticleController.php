<?php

namespace App\Http\Controllers;

use App\Mail\NewArticleMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::paginate(5); #$articles = Article::all();

        return view('articles.index', compact('articles'));#передаем в blade
    }

    public function create()
    {
        Gate::authorize('create', Article::class);

        return view('articles.create');
    }

    public function store(Request $request)////браузер отправляет на сервер заголовок и содержание
    {
        Gate::authorize('create', Article::class);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = Article::create($data);

        $moderator = User::whereHas('role', function ($query) {
            $query->where('name', 'moderator');
        })->first();

        if ($moderator) {
            Mail::to($moderator->email)->send(new NewArticleMail($article));
        }

        return redirect()->route('articles.index');
    }

    public function show(Article $article)
    {
        $article->load([
            'comments' => function ($query) {
                $query->where('is_approved', true);
            },
            'comments.user'
        ]);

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

        return redirect()->route('articles.index', [
            'page' => max(1, (int) $request->input('page', 1))
        ]);
    }

    public function destroy(Article $article)
    {
        Gate::authorize('delete', $article);

        $article->delete();

        return redirect()->route('articles.index');
    }
}
