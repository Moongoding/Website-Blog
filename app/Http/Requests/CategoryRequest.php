<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    public function rules()
    {
        $category = $this->route('category');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore(optional($category)->id),
            ],
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('categories', 'slug')->ignore(optional($category)->id),
            ],
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'nama kategori',
            'slug' => 'slug',
        ];
    }
}
