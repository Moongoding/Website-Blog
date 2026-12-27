<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    public function index()
    {
        $filters = request()->only(['search', 'category', 'author']);

        $categoryName = !empty($filters['category'])
            ? optional(Category::where('slug', $filters['category'])->first())->name
            : null;

        $authorName = !empty($filters['author'])
            ? optional(User::where('username', $filters['author'])->first())->name
            : null;

        $title = 'Artikel';
        if ($categoryName) {
            $title .= ' dalam ' . $categoryName;
        }
        if ($authorName) {
            $title .= ' oleh ' . $authorName;
        }

        $posts = Post::with(['author', 'category'])
            ->filter($filters)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount('posts')->orderBy('name')->get();
        $authors = User::has('posts')->orderBy('name')->get(['id', 'name', 'username']);

        return view('posts', [
            'title' => $title,
            'posts' => $posts,
            'categories' => $categories,
            'authors' => $authors,
            'categoryName' => $categoryName,
            'authorName' => $authorName,
            'filters' => $filters,
        ]);
    }

    public function show(Post $post)
    {
        $post->load(['author', 'category']);
        $post->increment('views');

        $relatedPosts = Post::with(['author', 'category'])
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('post', [
            'title' => $post->title,
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}
