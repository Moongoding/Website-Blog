# Website-Blog (KMM Blog)

Blog & CMS full-stack yang dibangun dengan **Laravel 8**, **Bootstrap 5.3**, dan **MySQL**. Proyek ini mencakup halaman publik yang nyaman dibaca, pencarian dan filter artikel, dashboard author untuk menulis, serta panel administrator untuk mengelola kategori dan seluruh artikel.

> **Showcase portofolio:** buka [`docs/index.html`](docs/index.html) (atau GitHub Pages: <https://moongoding.github.io/Website-Blog/>) untuk melihat ringkasan fitur, arsitektur, galeri tangkapan layar, dan panduan menjalankan proyek.

## Daftar Isi

- [Fitur](#fitur)
- [Teknologi](#teknologi)
- [Struktur & Arsitektur](#struktur--arsitektur)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Pengujian](#pengujian)
- [Showcase GitHub Pages](#showcase-github-pages)
- [Penulis](#penulis)
- [Lisensi](#lisensi)

## Fitur

### Halaman publik
- **Beranda & arsip artikel** dengan hero, artikel pilihan, kartu artikel, dan pagination yang rapi.
- **Pencarian artikel** pada judul, ringkasan, dan isi (wildcard `LIKE` di-escape dan kondisi pencarian dikelompokkan dengan benar).
- **Filter kategori dan penulis** yang dapat digabung dengan pencarian; parameter filter tetap terbawa antar halaman.
- **Detail artikel** dengan estimasi waktu baca, progress bar, artikel terkait dari kategori yang sama, kotak penulis, penghitung views, serta tombol berbagi (X/Twitter, Facebook, LinkedIn, WhatsApp) dan salin tautan.
- **Halaman kategori** dengan jumlah artikel per kategori.
- **Halaman Tentang** penulis dan proyek.
- **Mode terang/gelap** yang tersimpan di `localStorage`, tampilan responsif, serta dukungan `prefers-reduced-motion`.
- Halaman error kustom **403** dan **404**.

### Autentikasi & otorisasi
- Login dan registrasi author baru (password minimal 8 karakter dan terkonfirmasi).
- Rate limiting login (5 percobaan per 60 detik).
- **Role**: `admin` dan `author`.
- Otorisasi berlapis: `PostPolicy` (author hanya boleh mengubah/menghapus artikelnya sendiri; admin dapat mengelola semua), Gate `admin`, dan middleware `IsAdmin`.

### Dashboard
- **Dashboard author**: kartu statistik, artikel terbaru, dan artikel terpopuler.
- **CRUD artikel** dengan Form Request (`StorePostRequest`, `UpdatePostRequest`), CKEditor 4 lokal, slug otomatis/unik via endpoint AJAX, ringkasan otomatis jika dikosongkan, serta **upload gambar sampul** dengan pratinjau (JPG/PNG/WebP, maks. 3 MB; gambar lama dihapus saat diganti).
- **Manajemen kategori (admin)**: tambah, edit, hapus dengan slug otomatis; kategori yang masih memiliki artikel tidak dapat dihapus.
- **Kelola semua artikel (admin)**: daftar lintas penulis dengan filter pencarian/kategori/penulis dan aksi hapus.

### Data & kualitas kode
- Eager loading relasi (`author`, `category`) dan `withCount('posts')` untuk menghindari **N+1 query**.
- Pencarian, filter, dan urutan dipusatkan di scope `Post::filter()`.
- Identitas situs, data penulis, dan kredensial demo dipusatkan di `config/site.php`.
- Seeder realistis: **30 artikel** berbahasa Indonesia, **5 kategori**, dan **4 pengguna** (1 admin, 3 author).
- **Feature test** untuk halaman publik, filter, detail artikel, otorisasi, CRUD, kategori, dan login.

## Teknologi

| Lapisan | Teknologi |
| --- | --- |
| Backend | PHP 8.2, Laravel 8.83 |
| Database | MySQL |
| Frontend | Blade, Bootstrap 5.3 (lokal), Bootstrap Icons 1.10.5 (lokal), CSS & JS kustom |
| Editor | CKEditor 4 (lokal, `public/ckeditor`) |
| Slug | `cviebrock/eloquent-sluggable` |
| Pengujian | PHPUnit / `php artisan test` |

## Struktur & Arsitektur

```
app/
├── Http/
│   ├── Controllers/     # PostController, DashboardController, DashboardPostController, AdminCategoryController, AdminPostController, ...
│   ├── Middleware/      # IsAdmin (guest → login, non-admin → 403)
│   └── Requests/        # StorePostRequest, UpdatePostRequest, CategoryRequest, LoginRequest, RegisterRequest
├── Models/              # Post (scopeFilter, accessor), Category, User
├── Policies/            # PostPolicy
└── Providers/           # AuthServiceProvider (policy + gate admin), AppServiceProvider

config/site.php          # identitas situs, penulis, kredensial demo
database/
├── factories/           # UserFactory (state admin()), CategoryFactory, PostFactory
├── migrations/          # termasuk 2023_08_20_000000_add_views_and_indexes_to_posts_table.php
└── seeders/             # DatabaseSeeder, PostSeeder (18 artikel kurasi + 12 artikel factory)

resources/views/
├── layouts/             # layout publik
├── partials/            # navbar, footer, alerts, pagination, post-cover, post-card
├── dashboard/           # layout dashboard + halaman posts, categories, allpost
└── ...                  # posts, post, categories, about, login, register, errors

public/
├── css/app.css, css/admin.css
├── js/app.js, js/admin.js
└── template/assets/vendor/  # Bootstrap & Bootstrap Icons lokal

docs/                    # showcase statis untuk GitHub Pages
routes/web.php           # route bernama: home, posts.*, categories.*, about, login*, register*, dashboard.*
```

## Instalasi

**Prasyarat:** PHP 8.1+ (disarankan 8.2) dengan ekstensi `pdo_mysql`, `gd`, `fileinfo`, `mbstring`, `openssl`; Composer; MySQL (misalnya melalui Laragon/XAMPP).

1. Clone repositori:

   ```bash
   git clone https://github.com/Moongoding/Website-Blog.git
   cd Website-Blog
   ```

2. Pasang dependensi PHP:

   ```bash
   composer install
   ```

3. Salin berkas environment lalu sesuaikan kredensial database:

   ```bash
   copy .env.example .env    # Windows
   # cp .env.example .env    # macOS / Linux
   php artisan key:generate
   ```

   Pastikan `APP_NAME="KMM Blog"` dan `DB_DATABASE=Website-blog` (atau nama database lain yang Anda buat di MySQL). Proyek ini tidak menggunakan SQLite.

4. Buat database di MySQL, lalu jalankan migrasi dan seeder:

   ```bash
   php artisan migrate:fresh --seed
   ```

5. Buat symbolic link untuk file upload:

   ```bash
   php artisan storage:link
   ```

6. Jalankan server pengembangan:

   ```bash
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

> Jika ingin mereset data kapan saja, jalankan kembali `php artisan migrate:fresh --seed`.

## Akun Demo

Dibuat oleh seeder (`config/site.php` → `demo`):

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@blog.test` | `password` |
| Author | `raka@blog.test` | `password` |

Akun author lain pada data seed: `salsabila@blog.test` dan `dimas@blog.test` (password sama). Anda juga bisa mendaftar melalui halaman `/register` untuk membuat akun author baru.

## Pengujian

Proyek ini berjalan di lingkungan tanpa ekstensi SQLite, sehingga test menggunakan **database MySQL terpisah** yang dikonfigurasi di `phpunit.xml`:

```xml
<server name="DB_CONNECTION" value="mysql"/>
<server name="DB_DATABASE" value="website_blog_testing"/>
```

1. Buat database kosong bernama `website_blog_testing` di MySQL (tidak akan menyentuh database pengembangan `Website-blog`).
2. Jalankan:

   ```bash
   php artisan test
   ```

Test mencakup:

- Halaman beranda menampilkan artikel dengan relasi yang di-eager load.
- Kombinasi pencarian + kategori tidak mengembalikan artikel yang salah.
- Filter berdasarkan penulis.
- Detail artikel menambah counter views dan menampilkan artikel terkait.
- Tamu diarahkan ke login saat mengakses dashboard.
- Author dapat membuat artikel; validasi input yang tidak valid ditolak.
- Author tidak dapat mengubah/menghapus artikel milik orang lain (403).
- Pemilik artikel dapat mengubah dan menghapus artikelnya.
- Hanya admin yang dapat mengelola kategori; admin dapat menghapus artikel siapa pun.
- Kategori yang masih memiliki artikel tidak dapat dihapus.
- Seluruh halaman dashboard dan halaman publik utama dapat dirender.
- Login dengan kredensial valid.

## Showcase GitHub Pages

Halaman portofolio statis tersedia di [`docs/index.html`](docs/index.html) dan dirancang untuk dipublikasikan melalui GitHub Pages (Settings → Pages → Source: branch `main`, folder `/docs`).

- Halaman sepenuhnya mandiri (CSS & JS inline) dengan font dari Google Fonts.
- Galeri menggunakan gambar di `docs/assets/`:
  - `home-page.png`
  - `article-page.png`
  - `dashboard-page.png`
- Selama gambar belum tersedia, halaman menampilkan placeholder yang menyebutkan nama file yang dibutuhkan. Lihat [`docs/assets/README.md`](docs/assets/README.md) untuk panduan pengambilan screenshot.

## Penulis

**Krisma Mochamad Muldan** — Web Developer

- GitHub: [github.com/Moongoding](https://github.com/Moongoding)
- LinkedIn: [linkedin.com/in/krisma-muldan](https://linkedin.com/in/krisma-muldan)
- Email: [krismamuldan@gmail.com](mailto:krismamuldan@gmail.com)

## Lisensi

Dirilis di bawah [Lisensi MIT](https://opensource.org/licenses/MIT). Bebas digunakan, dimodifikasi, dan didistribusikan sesuai ketentuan lisensi.
