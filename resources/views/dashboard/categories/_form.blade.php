@php
    $isEdit = isset($category);
@endphp

<div class="row justify-content-start">
    <div class="col-lg-8 col-xl-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>Detail Kategori</h2>
            </div>
            <div class="admin-card-body">
                <form action="{{ $action }}" method="POST" novalidate>
                    @csrf
                    @if ($method !== 'POST')
                        @method($method)
                    @endif

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name"
                            class="form-control form-control-lg @error('name') is-invalid @enderror"
                            value="{{ old('name', $category->name ?? '') }}"
                            placeholder="Contoh: Web Programming" required autofocus
                            @unless ($isEdit)
                                data-slug-source
                                data-slug-target="#slug"
                                data-slug-url="{{ route('dashboard.categories.checkSlug') }}"
                                data-slug-param="name"
                            @endunless>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-secondary small">/posts?category=</span>
                            <input type="text" id="slug" name="slug"
                                class="form-control @error('slug') is-invalid @enderror"
                                value="{{ old('slug', $category->slug ?? '') }}"
                                placeholder="web-programming" required>
                            @if ($isEdit)
                                <button type="button" class="btn btn-outline-secondary"
                                    data-slug-generate
                                    data-slug-from="#name"
                                    data-slug-target="#slug"
                                    data-slug-url="{{ route('dashboard.categories.checkSlug') }}"
                                    data-slug-param="name">
                                    <i class="bi bi-magic"></i> Buat ulang
                                </button>
                            @endif
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-text">Gunakan huruf kecil, angka, dan tanda hubung. Slug dibuat otomatis dari nama.</div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> {{ $submitLabel }}
                        </button>
                        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
