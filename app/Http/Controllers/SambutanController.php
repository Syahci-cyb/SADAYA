<?php

namespace App\Http\Controllers;

use App\Models\Post;

/**
 * SambutanController
 * -------------------
 * Model  : App\Models\Post (untuk menampilkan berita terbaru di bawah sambutan).
 * Views  : resources/views/frontend/sambutan/index.blade.php
 * Routes : GET /sambutan-ketua (frontend.sambutan)
 */
class SambutanController extends Controller
{
    public function index()
    {
        $recentPosts = Post::withCount('comments')
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.sambutan.index', compact('recentPosts'));
    }
}
