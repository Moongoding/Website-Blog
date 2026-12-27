<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, Sluggable;

    /**
     * Atribut yang boleh diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'user_id',
        'title',
        'slug',
        'image',
        'excerpt',
        'body',
        'views',
        'published_at',
    ];

    /**
     * Relasi yang selalu di-eager-load untuk mencegah N+1 query.
     *
     * @var array<int, string>
     */
    protected $with = ['author', 'category'];

    protected $casts = [
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    /**
     * Filter artikel berdasarkan kata kunci, kategori, dan penulis.
     * Pencarian dibungkus dalam satu grup where agar tidak bocor
     * ketika digabung dengan filter lain.
     */
    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($query, $search) {
                $search = trim($search);
                $escaped = addcslashes($search, '%_\\');
                $term = '%' . $escaped . '%';

                $query->where(function ($query) use ($term) {
                    $query->where('title', 'like', $term)
                        ->orWhere('excerpt', 'like', $term)
                        ->orWhere('body', 'like', $term);
                });
            })
            ->when($filters['category'] ?? null, function ($query, $category) {
                $query->whereHas('category', function ($query) use ($category) {
                    $query->where('slug', $category);
                });
            })
            ->when($filters['author'] ?? null, function ($query, $author) {
                $query->whereHas('author', function ($query) use ($author) {
                    $query->where('username', $author);
                });
            });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    /**
     * Estimasi waktu baca (menit) berdasarkan jumlah kata pada body.
     */
    public function getReadingTimeAttribute(): int
    {
        $words = str_word_count(strip_tags($this->body ?? ''));

        return max(1, (int) ceil($words / 200));
    }

    /**
     * URL publik gambar sampul (null jika tidak ada gambar).
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * Excerpt otomatis dari body bila belum diisi.
     */
    public static function makeExcerpt(string $body, int $limit = 180): string
    {
        $text = preg_replace('/\s+/', ' ', strip_tags($body));

        return Str::limit(trim($text), $limit);
    }
}
