<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize()
    {
        $post = $this->route('post');

        return $post !== null && $this->user()->can('update', $post);
    }

    public function rules()
    {
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('posts', 'slug')->ignore($post->id),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string'],
        ];
    }

    public function attributes()
    {
        return [
            'title' => 'judul',
            'slug' => 'slug',
            'category_id' => 'kategori',
            'image' => 'gambar',
            'excerpt' => 'ringkasan',
            'body' => 'isi artikel',
        ];
    }

    public function messages()
    {
        return [
            'slug.unique' => 'Slug sudah digunakan, gunakan slug lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'image.max' => 'Ukuran gambar maksimal 3 MB.',
        ];
    }
}
