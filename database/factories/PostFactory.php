<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $paragraphs = collect($this->faker->paragraphs(mt_rand(5, 9)));
        $body = $paragraphs
            ->map(function ($paragraph) {
                return '<p>' . $paragraph . '</p>';
            })
            ->implode('');

        $title = rtrim($this->faker->unique()->sentence(mt_rand(4, 8)), '.');

        return [
            'title' => $title,
            'excerpt' => Str::limit(strip_tags($body), 180),
            'body' => $body,
            'image' => null,
            'views' => random_int(20, 900),
            'published_at' => now(),
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
