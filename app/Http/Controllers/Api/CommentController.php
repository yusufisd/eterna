<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewCommentNotification;
use App\Events\CommentCreated;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        $query = $post->comments()->with('user');

        if (!auth()->check() || auth()->user()->role !== 'admin') {
            $query->approved();
        }

        $comments = $query->latest()->get();

        return response()->json($comments);
    }

    public function store(Request $request, Post $post)
    {
        $this->authorize('create', Comment::class);

        $request->validate([
            'content' => 'required|string',
        ]);

        $status = $request->user()->role === 'admin' ? 'approved' : 'pending';

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
            'status' => $status,
            'approved_at' => $status === 'approved' ? now() : null,
            'approved_by' => $status === 'approved' ? $request->user()->id : null,
        ]);

        $post->user->notify(new NewCommentNotification($comment));

        CommentCreated::dispatch($comment);

        return response()->json($comment->load('user'), 201);
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $request->validate([
            'content' => 'required|string',
        ]);

        $comment->update(['content' => $request->content]);

        return response()->json($comment);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json(['message' => 'Yorum silindi'], 200);
    }

    public function approve(Comment $comment)
    {
        $this->authorize('approve', $comment);

        $comment->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        return response()->json($comment);
    }

    public function reject(Comment $comment)
    {
        $this->authorize('reject', $comment);

        $comment->update(['status' => 'rejected']);

        return response()->json($comment);
    }

    public function pending()
    {
        $this->authorize('viewAny', Comment::class);

        $comments = Comment::with(['user', 'post'])
            ->pending()
            ->latest()
            ->paginate(15);

        return response()->json($comments);
    }
}
