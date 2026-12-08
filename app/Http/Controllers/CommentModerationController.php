<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Support\Facades\Gate;

class CommentModerationController extends Controller
{
    public function index()
    {
        Gate::authorize('moderate-comments');

        $comments = Comment::where('is_approved', false)
            ->with(['user', 'article'])
            ->latest()
            ->get();

        return view('comments.moderation', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->update(['is_approved' => true]);

        return redirect()->route('comments.moderation');
    }

    public function reject(Comment $comment)
    {
        Gate::authorize('moderate-comments');

        $comment->delete();

        return redirect()->route('comments.moderation');
    }
}