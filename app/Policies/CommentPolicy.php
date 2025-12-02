<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CommentPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Comment $comment): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Comment $comment): bool
    {
        return $user->role === 'admin' || $comment->user_id === $user->id;
    }

    public function delete(User $user, Comment $comment): bool
    {
        return $user->role === 'admin' || $comment->user_id === $user->id;
    }

    public function restore(User $user, Comment $comment): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Comment $comment): bool
    {
        return $user->role === 'admin';
    }

    public function approve(User $user, Comment $comment): bool
    {
        return $user->role === 'admin';
    }

    public function reject(User $user, Comment $comment): bool
    {
        return $user->role === 'admin';
    }
}
