@php
    $isEdit = isset($post);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h2>Konten Artikel</h2>
                </div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title"
                            class="form-control form-control-lg @error('title') is-invalid @enderror"
                            value="{{ old('title', $post->title ?? '') }}"
                            placeholder="Contoh: Memahami Eloquent Eager Loading" required autofocus
                            @unless ($isEdit)
                                data-slug-source
                                data-slug-target="#slug"
                                data-slug-url="{{ route('dashboard.posts.checkSlug') }}"
                                data-slug-param="title"
                            @endunless>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug URL <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-secondary small">/posts/</span>
                            <input type="text" id="slug" name="slug"
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $post->slug ?? '') }}"
                                placeholder="judul-artikel" required>
                            @if ($isEdit)
                                <button type="button" class="btn btn-outline-secondary"
                                    data-slug-generate
                                    data-slug-from="#title"
                                    data-slug-target="#slug"
                                    data-slug-url="{{ route('dashboard.posts.checkSlug') }}"
                                    data-slug-param="title">
                                    <i class="bi bi-magic"></i> Buat ulang
                                </button>
                            @endif
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">
                            @if ($isEdit)
                                Ubah hanya jika perlu, karena URL artikel lama akan ikut berubah.
                            @else
                                Slug dibuat otomatis dari judul dan masih bisa Anda sesuaikan.
                            @endif
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="editor" class="form-label">Isi Artikel <span class="text-danger">*</span></label>
                        <div class="editor-shell">
                            <textarea id="editor" name="body" rows="12"
                                class="form-control @error('body') is-invalid @enderror">{{ old('body', $post->body ?? '') }}</textarea>
                        </div>
                        @error('body')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h2>Publikasi</h2>
                </div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select id="category_id" name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="" disabled {{ old('category_id', $post->category_id ?? '') ? '' : 'selected' }}>
                                Pilih kategori
                            </option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (string) old('category_id', $post->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="excerpt" class="form-label">
                            Ringkasan <span class="text-secondary fw-normal">(opsional)</span>
                        </label>
                        <textarea id="excerpt" name="excerpt" rows="4"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            placeholder="Ringkasan singkat untuk kartu artikel...">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Kosongkan untuk membuat ringkasan otomatis dari isi artikel.</div>
                    </div>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h2>Gambar Sampul</h2>
                </div>
                <div class="admin-card-body">
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                        class="form-control @error('image') is-invalid @enderror"
                        data-image-input
                        data-image-preview="#imagePreview"
                        data-image-wrapper="#imagePreviewWrap"
                        data-image-name="#imageName">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text mb-3">Format JPG, PNG, atau WebP. Maksimal 3 MB.</div>

                    <div class="image-preview-wrap {{ ($isEdit && $post->image) ? '' : 'd-none' }}" id="imagePreviewWrap" data-image-wrapper>
                        <img id="imagePreview" data-image-preview
                            src="{{ ($isEdit && $post->image) ? $post->image_url : '' }}"
                            alt="Pratinjau gambar sampul">
                        <div class="small text-secondary mt-2 text-truncate" id="imageName" data-image-name>
                            {{ ($isEdit && $post->image) ? basename($post->image) : '' }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary py-2">
                    <i class="bi bi-save me-1"></i> {{ $submitLabel }}
                </button>
                <a href="{{ route('dashboard.posts.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>

@push('scripts')
    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (window.CKEDITOR) {
            CKEDITOR.replace('editor', {
                height: 460,
                removePlugins: 'elementspath',
                resize_enabled: true
            });
        }
    </script>
@endpush
