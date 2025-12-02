<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with(['user', 'categories', 'comments']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('category')) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->latest()->paginate(15);

        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'title' => $request->title,
            'content' => $request->content,
            'excerpt' => $request->excerpt,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        if ($request->has('categories')) {
            $post->categories()->sync($request->categories);
        }

        return response()->json($post->load(['user', 'categories']), 201);
    }

    public function show($slug)
    {
        $post = Post::with(['user', 'categories', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->authorize('view', $post);

        return response()->json($post);
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'excerpt' => 'nullable|string',
            'status' => 'sometimes|in:draft,published',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);

        $post->update($request->only(['title', 'content', 'excerpt', 'status']));

        if ($request->has('categories')) {
            $post->categories()->sync($request->categories);
        }

        return response()->json($post->load(['user', 'categories']));
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $post->delete();

        return response()->json(['message' => 'Post silindi'], 200);
    }

    public function publish(Post $post)
    {
        $this->authorize('update', $post);

        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return response()->json($post);
    }

    public function uploadMedia(Request $request, Post $post)
    {
        $this->authorize('update', $post);

        $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        $post->addMediaFromRequest('image')
            ->toMediaCollection('featured');

        return response()->json([
            'message' => 'Görsel yüklendi',
            'url' => $post->getFirstMediaUrl('featured'),
        ]);
    }
}
