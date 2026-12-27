<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $password = Hash::make(config('site.demo.admin.password', 'password'));

        // Administrator / owner
        User::updateOrCreate(
            ['email' => config('site.demo.admin.email', 'admin@blog.test')],
            [
                'name' => config('site.author.name', 'Krisma Mochamad Muldan'),
                'username' => config('site.author.username', 'krisma'),
                'password' => $password,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // Authors
        $authors = [
            ['name' => 'Raka Pratama', 'username' => 'raka', 'email' => 'raka@blog.test'],
            ['name' => 'Salsabila Putri', 'username' => 'salsabila', 'email' => 'salsabila@blog.test'],
            ['name' => 'Dimas Anggara', 'username' => 'dimas', 'email' => 'dimas@blog.test'],
        ];

        foreach ($authors as $author) {
            User::updateOrCreate(
                ['email' => $author['email']],
                [
                    'name' => $author['name'],
                    'username' => $author['username'],
                    'password' => $password,
                    'is_admin' => false,
                    'email_verified_at' => now(),
                ]
            );
        }

        // Categories
        $categories = [
            'Laravel',
            'Web Programming',
            'Web Design',
            'Karier & Produktivitas',
            'Personal',
        ];

        foreach ($categories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        $this->call(PostSeeder::class);
    }
}
