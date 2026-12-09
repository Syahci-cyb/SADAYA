<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewCommentNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * BeritaController
 * -----------------
 * Model  : App\Models\Post
 * Views  : resources/views/frontend/berita/index.blade.php, detail.blade.php
 * Routes : GET    /berita              (frontend.posts.index)
 *          GET    /berita/{slug}       (frontend.posts.show)
 *          POST   /berita/{slug}/komentar (frontend.posts.comment)
 *          DELETE /komentar/{comment}  (frontend.comments.destroy)
 */
class BeritaController extends Controller
{
    public function index()
    {
        $posts = Post::withCount('comments')
            ->where('is_published', true)
            ->latest('published_at')
            ->paginate(9);

        return view('frontend.berita.index', compact('posts'));
    }

    public function show(Request $request, $slug)
    {
        $post = Post::with(['comments.user', 'comments.replies.user'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $sessionKey = 'viewed_post_' . $post->id;
        if (! $request->session()->has($sessionKey)) {
            $post->increment('view_count');
            $request->session()->put($sessionKey, true);
        }

        $recentPosts = Post::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->select(['id', 'slug', 'title', 'image', 'published_at'])
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('frontend.berita.detail', compact('post', 'recentPosts'));
    }

    public function storeComment(Request $request, $slug): JsonResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            return response()->json([
                'success' => false,
                'message' => 'Mohon verifikasi email terlebih dahulu agar dapat mengirimkan komentar.',
            ], 403);
        }

        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $parentId = $validated['parent_id'] ?? null;
        if ($parentId && ! $post->comments()->whereKey($parentId)->exists()) {
            abort(404);
        }

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        User::where('role', 'admin')
            ->where('id', '!=', $request->user()->id)
            ->get()
            ->each->notify(new NewCommentNotification($comment));

        $commentHtml = view('frontend.berita._comment', [
            'comment' => $comment,
            'depth' => $parentId ? 1 : 0,
            'postSlug' => $post->slug,
        ])->render();

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil diposting',
            'comment_html' => $commentHtml,
            'comment_count' => $post->comments()->count(),
        ]);
    }

    public function destroyComment(Request $request, Comment $comment): JsonResponse
    {
        if ($comment->user_id !== $request->user()->id) {
            abort(403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dihapus',
        ]);
    }
}