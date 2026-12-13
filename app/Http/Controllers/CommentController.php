<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Cache;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'content' => 'required|string',
        ]);

        $data['user_id'] = $request->user()->id;

        $comment = Comment::create($data);

        // ЛР13 — очищаем кеш статьи после создания комментария
        Cache::forget('article_' . $comment->article_id);

        return redirect()
            ->route('articles.show', $comment->article_id)
            ->with('success', 'Ваш комментарий отправлен и ожидает модерации.');
    }

    public function show(Comment $comment)
    {
        return redirect()->route('articles.show', $comment->article_id);
    }

    public function edit(Comment $comment)
    {
        Gate::authorize('manage-comments', $comment);

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('manage-comments', $comment);

        $data = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($data);

        // ЛР13 — очищаем кеш статьи после редактирования комментария
        Cache::forget('article_' . $comment->article_id);

        return redirect()->route('articles.show', $comment->article_id);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('manage-comments', $comment);

        $articleId = $comment->article_id;

        $comment->delete();

        // ЛР13 — очищаем кеш статьи после удаления комментария
        Cache::forget('article_' . $articleId);

        return redirect()->route('articles.show', $articleId);
    }
}
