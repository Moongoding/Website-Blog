@php
    $authorName = optional($post->author)->name ?? 'Anonim';
    $authorUsername = optional($post->author)->username;
@endphp

<article class="post-card card border-0 h-100">
    <a href="{{ route('posts.show', $post) }}" class="post-card-cover" aria-label="Baca {{ $post->title }}">
        @include('partials.post-cover', ['post' => $post])
    </a>

    <div class="card-body d-flex flex-column p-4">
        @if ($post->category)
            <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="category-chip">
                {{ $post->category->name }}
            </a>
        @endif

        <h3 class="post-card-title">
            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
        </h3>

        <p class="post-card-excerpt">{{ \Illuminate\Support\Str::limit($post->excerpt, 120) }}</p>

        <div class="post-card-meta">
            <div class="d-flex align-items-center gap-2">
                @if ($authorUsername)
                    <a href="{{ route('posts.index', ['author' => $authorUsername]) }}" class="author-mini">
                        <span class="avatar-circle">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
                        {{ $authorName }}
                    </a>
                @else
                    <span class="author-mini">
                        <span class="avatar-circle">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
                        {{ $authorName }}
                    </span>
                @endif
            </div>
            <span>
                {{ $post->created_at->format('d M Y') }}
                <span class="mx-1">·</span>
                {{ $post->reading_time }} min baca
            </span>
        </div>
    </div>
</article>
