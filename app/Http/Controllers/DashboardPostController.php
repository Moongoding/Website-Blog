<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardPostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['category', 'author'])
            ->where('user_id', auth()->id())
            ->filter(request()->only('search'))
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        return view('dashboard.posts.index', [
            'title' => 'Artikel Saya',
            'posts' => $posts,
        ]);
    }

    public function create()
    {
        return view('dashboard.posts.create', [
            'title' => 'Tulis Artikel',
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('post-images', 'public');
        }

        $data['user_id'] = $request->user()->id;
        if (empty($data['excerpt'] ?? null)) {
            $data['excerpt'] = Post::makeExcerpt($data['body']);
        }

        Post::create($data);

        return redirect()
            ->route('dashboard.posts.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function show(Post $post)
    {
        $post->load(['category', 'author']);

        return view('dashboard.posts.show', [
            'title' => 'Detail Artikel',
            'post' => $post,
        ]);
    }

    public function edit(Post $post)
    {
        $this->authorize('update', $post);

        return view('dashboard.posts.edit', [
            'title' => 'Edit Artikel',
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('post-images', 'public');
        }

        if (empty($data['excerpt'] ?? null)) {
            $data['excerpt'] = Post::makeExcerpt($data['body']);
        }

        $post->update($data);

        return redirect()
            ->route('dashboard.posts.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()
            ->route('dashboard.posts.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    public function checkSlug(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $slug = SlugService::createSlug(Post::class, 'slug', $request->title);

        return response()->json(['slug' => $slug]);
    }
}
