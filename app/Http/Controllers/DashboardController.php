<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $myPostsCount = Post::where('user_id', $user->id)->count();
        $myViews = (int) Post::where('user_id', $user->id)->sum('views');

        $stats = [
            [
                'label' => 'Artikel Saya',
                'value' => number_format($myPostsCount, 0, ',', '.'),
                'icon' => 'bi-file-earmark-text',
                'tone' => 'primary',
            ],
            [
                'label' => 'Total Views Artikel Saya',
                'value' => number_format($myViews, 0, ',', '.'),
                'icon' => 'bi-eye',
                'tone' => 'success',
            ],
            [
                'label' => 'Kategori',
                'value' => number_format(Category::count(), 0, ',', '.'),
                'icon' => 'bi-tags',
                'tone' => 'warning',
            ],
        ];

        if ($user->isAdmin()) {
            $stats[] = [
                'label' => 'Semua Artikel',
                'value' => number_format(Post::count(), 0, ',', '.'),
                'icon' => 'bi-collection',
                'tone' => 'info',
            ];
            $stats[] = [
                'label' => 'Pengguna Terdaftar',
                'value' => number_format(User::count(), 0, ',', '.'),
                'icon' => 'bi-people',
                'tone' => 'danger',
            ];
        }

        $recentPosts = Post::with(['category', 'author'])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $popularPosts = Post::with(['category', 'author'])
            ->orderByDesc('views')
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'recentPosts' => $recentPosts,
            'popularPosts' => $popularPosts,
        ]);
    }
}
