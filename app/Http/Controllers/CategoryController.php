<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        return view('categories', [
            'title' => 'Kategori',
            'categories' => Category::withCount('posts')->orderBy('name')->get(),
        ]);
    }
}
