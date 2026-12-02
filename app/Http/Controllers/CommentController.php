<?php

namespace App\Http\Controllers;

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

        $comment = Comment::create($data);

        return redirect()->route('articles.show', $comment->article_id);
    }


    public function show(Comment $comment)
    {
        return redirect()->route('articles.show', $comment->article_id);
    }


    public function edit(Comment $comment)
    {
        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
    {
        $data = $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update($data);

        return redirect()->route('articles.show', $comment->article_id);
    }



    public function destroy(Comment $comment)
    {
        $articleId = $comment->article_id;

        $comment->delete();

        return redirect()->route('articles.show', $articleId);
    }

}
