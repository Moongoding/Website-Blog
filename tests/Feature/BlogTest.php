<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_posts_with_eager_loaded_relations()
    {
        $post = Post::factory()->create(['title' => 'Artikel Pertama di Blog']);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Artikel Pertama di Blog');

        $posts = $response->viewData('posts');
        $this->assertTrue($posts->first()->relationLoaded('author'));
        $this->assertTrue($posts->first()->relationLoaded('category'));
    }

    public function test_search_and_category_filter_are_combined_without_leaking_results()
    {
        $laravel = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $design = Category::factory()->create(['name' => 'Desain', 'slug' => 'desain']);

        $matching = Post::factory()->create([
            'title' => 'Laravel Dasar untuk Pemula',
            'body' => '<p>Materi pengenalan framework.</p>',
            'category_id' => $laravel->id,
        ]);

        $leaking = Post::factory()->create([
            'title' => 'Catatan Desain Antarmuka',
            'body' => '<p>Belajar Laravel sambil mendesain.</p>',
            'category_id' => $design->id,
        ]);

        $response = $this->get(route('posts.index', ['search' => 'Laravel', 'category' => 'laravel']));

        $response->assertOk();
        $response->assertSee($matching->title);
        $response->assertDontSee($leaking->title);
    }

    public function test_posts_can_be_filtered_by_author()
    {
        $author = User::factory()->create(['name' => 'Penulis Spesial', 'username' => 'spesial']);
        $other = User::factory()->create(['username' => 'lain']);

        $own = Post::factory()->create(['title' => 'Tulisan Penulis Spesial', 'user_id' => $author->id]);
        $otherPost = Post::factory()->create(['title' => 'Tulisan Penulis Lain', 'user_id' => $other->id]);

        $response = $this->get(route('posts.index', ['author' => 'spesial']));

        $response->assertOk();
        $response->assertSee($own->title);
        $response->assertDontSee($otherPost->title);
    }

    public function test_post_detail_increments_views_and_shows_related_posts()
    {
        $category = Category::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
        $otherCategory = Category::factory()->create(['name' => 'Desain', 'slug' => 'desain']);

        $post = Post::factory()->create(['title' => 'Artikel Utama', 'category_id' => $category->id, 'views' => 0]);
        $related = Post::factory()->create(['title' => 'Artikel Terkait Kategori Sama', 'category_id' => $category->id]);
        $unrelated = Post::factory()->create(['title' => 'Artikel Kategori Berbeda', 'category_id' => $otherCategory->id]);

        $response = $this->get(route('posts.show', $post));

        $response->assertOk();
        $response->assertSee('Artikel Utama');
        $response->assertSee('Artikel Terkait Kategori Sama');
        $response->assertDontSee('Artikel Kategori Berbeda');
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'views' => 1]);
    }

    public function test_guest_is_redirected_to_login_when_accessing_dashboard()
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('dashboard.posts.index'))->assertRedirect(route('login'));
        $this->get(route('dashboard.categories.index'))->assertRedirect(route('login'));
    }

    public function test_author_can_create_a_post_from_dashboard()
    {
        $author = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($author)->post(route('dashboard.posts.store'), [
            'title' => 'Artikel Baru dari Dashboard',
            'slug' => 'artikel-baru-dari-dashboard',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan singkat artikel.',
            'body' => '<p>Isi artikel yang cukup panjang untuk diuji.</p>',
        ]);

        $response->assertRedirect(route('dashboard.posts.index'));
        $this->assertDatabaseHas('posts', [
            'slug' => 'artikel-baru-dari-dashboard',
            'user_id' => $author->id,
            'category_id' => $category->id,
        ]);
    }

    public function test_store_post_validation_returns_errors_for_invalid_input()
    {
        $author = User::factory()->create();

        $response = $this->actingAs($author)->post(route('dashboard.posts.store'), [
            'title' => '',
            'slug' => '',
            'category_id' => 9999,
            'body' => '',
        ]);

        $response->assertSessionHasErrors(['title', 'slug', 'category_id', 'body']);
    }

    public function test_author_cannot_update_or_delete_another_users_post()
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id, 'category_id' => $category->id]);

        $this->actingAs($intruder)
            ->put(route('dashboard.posts.update', $post), [
                'title' => 'Judul Diubah',
                'slug' => $post->slug,
                'category_id' => $category->id,
                'body' => '<p>Isi baru.</p>',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('dashboard.posts.destroy', $post))
            ->assertForbidden();

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => $post->title]);
    }

    public function test_owner_can_update_and_delete_own_post()
    {
        $owner = User::factory()->create();
        $category = Category::factory()->create();
        $newCategory = Category::factory()->create();
        $post = Post::factory()->create(['user_id' => $owner->id, 'category_id' => $category->id]);

        $this->actingAs($owner)
            ->put(route('dashboard.posts.update', $post), [
                'title' => 'Judul Sudah Diperbarui',
                'slug' => 'judul-sudah-diperbarui',
                'category_id' => $newCategory->id,
                'body' => '<p>Isi artikel yang diperbarui.</p>',
            ])
            ->assertRedirect(route('dashboard.posts.index'));

        $post->refresh();
        $this->assertSame('Judul Sudah Diperbarui', $post->title);
        $this->assertSame($newCategory->id, $post->category_id);

        $this->actingAs($owner)
            ->delete(route('dashboard.posts.destroy', $post))
            ->assertRedirect(route('dashboard.posts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_only_admin_can_access_category_management()
    {
        $author = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($author)->get(route('dashboard.categories.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('dashboard.categories.index'))->assertOk();
    }

    public function test_admin_can_create_category_and_delete_any_post()
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->create(['user_id' => $author->id, 'category_id' => $category->id]);

        $this->actingAs($admin)
            ->post(route('dashboard.categories.store'), [
                'name' => 'Tips Karier',
                'slug' => 'tips-karier',
            ])
            ->assertRedirect(route('dashboard.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'tips-karier']);

        $this->actingAs($admin)
            ->delete(route('dashboard.allposts.destroy', $post))
            ->assertRedirect(route('dashboard.allposts.index'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_category_with_posts_cannot_be_deleted()
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        Post::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('dashboard.categories.destroy', $category))
            ->assertRedirect(route('dashboard.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_dashboard_and_public_pages_render_successfully()
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Kategori Uji']);
        $post = Post::factory()->create([
            'title' => 'Artikel Uji Dashboard',
            'user_id' => $admin->id,
            'category_id' => $category->id,
        ]);

        $this->actingAs($admin);

        $this->get(route('dashboard'))->assertOk()->assertSee('Artikel Terbaru Saya');
        $this->get(route('dashboard.posts.index'))->assertOk()->assertSee('Artikel Uji Dashboard');
        $this->get(route('dashboard.posts.create'))->assertOk()->assertSee('Konten Artikel');
        $this->get(route('dashboard.posts.show', $post))->assertOk()->assertSee('Artikel Uji Dashboard');
        $this->get(route('dashboard.posts.edit', $post))->assertOk()->assertSee('Konten Artikel');
        $this->get(route('dashboard.categories.index'))->assertOk()->assertSee('Kategori Uji');
        $this->get(route('dashboard.categories.create'))->assertOk()->assertSee('Detail Kategori');
        $this->get(route('dashboard.categories.edit', $category))->assertOk()->assertSee('Kategori Uji');
        $this->get(route('dashboard.allposts.index'))->assertOk()->assertSee('Artikel Uji Dashboard');
        $this->get(route('dashboard.allposts.index', ['search' => 'Dashboard', 'category' => $category->slug, 'author' => $admin->username]))
            ->assertOk()
            ->assertSee('Artikel Uji Dashboard');

        $this->get(route('posts.index'))->assertOk();
        $this->get(route('categories.index'))->assertOk()->assertSee('Kategori Uji');
        $this->get(route('about'))->assertOk()->assertSee(config('site.author.name'));

        $this->get(route('dashboard.posts.checkSlug', ['title' => 'Judul Baru']))
            ->assertOk()
            ->assertJson(['slug' => 'judul-baru']);
    }

    public function test_user_can_login_with_valid_credentials()
    {
        $user = User::factory()->create([
            'email' => 'penulis@example.test',
            'password' => bcrypt('rahasia123'),
            'is_admin' => false,
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'penulis@example.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }
}
