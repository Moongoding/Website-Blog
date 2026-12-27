# Aset Galeri Showcase

Halaman showcase (`docs/index.html`) menampilkan tiga tangkapan layar aplikasi. Selama file gambar belum ada, halaman otomatis menampilkan placeholder bergaya yang menyebutkan nama file yang dibutuhkan.

## File yang dibutuhkan

Simpan gambar dengan nama dan lokasi berikut:

| File | Halaman yang diambil | Saran isi |
| --- | --- | --- |
| `docs/assets/home-page.png` | `/` (Halaman Utama) | Hero, kolom pencarian, artikel pilihan, dan kartu artikel terbaru |
| `docs/assets/article-page.png` | `/posts/{slug}` (Detail Artikel) | Judul, cover, isi artikel, tombol berbagi, dan artikel terkait |
| `docs/assets/dashboard-page.png` | `/dashboard` (setelah login) | Kartu statistik, sidebar, dan tabel artikel terbaru |

## Panduan singkat

1. Jalankan aplikasi secara lokal:

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

2. Buka `http://127.0.0.1:8000` dan ambil screenshot halaman utama dengan lebar jendela sekitar 1440 px.
3. Login memakai akun demo:
   - Admin: `admin@blog.test` / `password`
   - Author: `raka@blog.test` / `password`
4. Buka salah satu artikel untuk mengambil `article-page.png`, lalu buka `/dashboard` untuk `dashboard-page.png`.
5. Simpan ketiga gambar ke folder ini dengan nama persis seperti tabel di atas (format PNG, rasio sekitar 16:10, lebar minimal 1200 px).
6. Commit dan push perubahan ke branch yang digunakan GitHub Pages. Tidak perlu mengubah `docs/index.html`; gambar akan langsung tampil menggantikan placeholder.

> Tip: gunakan mode terang atau gelap secara konsisten untuk ketiga gambar agar galeri terlihat serasi.
