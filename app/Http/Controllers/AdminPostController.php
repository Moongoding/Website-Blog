<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminPostController extends Controller
{
    public function index()
    {
        $filters = request()->only(['search', 'category', 'author']);

        $posts = Post::with(['category', 'author'])
            ->filter($filters)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.allpost.index', [
            'title' => 'Manajemen Artikel',
            'posts' => $posts,
            'categories' => Category::withCount('posts')->orderBy('name')->get(),
            'authors' => User::has('posts')->orderBy('name')->get(['id', 'name', 'username']),
            'filters' => $filters,
        ]);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()
            ->route('dashboard.allposts.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
