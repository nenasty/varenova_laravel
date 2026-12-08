<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Gate;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{


    public function store(Request $request)
    {
        $data = $request->validate([
            'article_id' => 'required|exists:articles,id', //указаннная новость должна сущ
            'content' => 'required|string',
        ]);

        $data['user_id'] = $request->user()->id; //айдишка тек пользователя к комму

        $comment = Comment::create($data);//Сохраняет комментарий вместе с ID его автора в базе данных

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
        Gate::authorize('manage-comments', $comment);//Проверяет, имеет ли пользователь право открыть форму редактирования комментария

        return view('comments.edit', compact('comment'));//есть текст для редакт
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('manage-comments', $comment);

        $data = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($data);

        return redirect()->route('articles.show', $comment->article_id);
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('manage-comments', $comment);

        $articleId = $comment->article_id;//сохраняем айди новости чтоб вернуться

        $comment->delete();

        return redirect()->route('articles.show', $articleId);
    }


}
