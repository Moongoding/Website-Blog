<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::whereIn('username', ['krisma', 'raka', 'salsabila', 'dimas'])
            ->get()
            ->keyBy('username');

        $categories = Category::whereIn('slug', [
            'laravel',
            'web-programming',
            'web-design',
            'karier-produktivitas',
            'personal',
        ])->get()->keyBy('slug');

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $posts = [
            [
                'title' => 'Memahami Service Container dan Dependency Injection di Laravel',
                'category' => 'laravel',
                'author' => 'krisma',
                'days_ago' => 2,
                'views' => 842,
                'body' => <<<'HTML'
<p>Dependency Injection sering terdengar rumit bagi developer yang baru masuk ke Laravel. Padahal konsep dasarnya sederhana: sebuah class tidak membuat dependensinya sendiri, melainkan menerimanya dari luar. Dengan begitu kode menjadi lebih mudah diuji dan diganti ketika kebutuhan berubah.</p>
<h2>Kenapa Service Container Penting?</h2>
<p>Service container adalah tempat Laravel menyimpan cara membuat objek dan menyelesaikan dependensi secara otomatis. Ketika Anda menuliskan <code>public function __construct(PostRepository $posts)</code>, container akan mencari tahu bagaimana cara membuat <code>PostRepository</code> beserta dependensinya.</p>
<ul>
    <li>Kode lebih longgar (loosely coupled) dan mudah diganti dengan implementasi lain.</li>
    <li>Pengujian unit lebih sederhana karena dependensi bisa di-mock.</li>
    <li>Konfigurasi tetap terpusat di service provider, bukan tersebar di controller.</li>
</ul>
<blockquote>Aturan praktisnya: jika sebuah class sulit diuji karena membuat objek di dalamnya, saatnya memindahkan pembuatan objek itu ke container.</blockquote>
<p>Mulailah dari hal kecil, misalnya membungkus logika query yang kompleks ke dalam repository atau service class. Setelah terbiasa, struktur aplikasi akan terasa jauh lebih rapi dan mudah dirawat.</p>
HTML,
            ],
            [
                'title' => 'Eloquent Eager Loading: Cara Sederhana Mencegah Masalah N+1 Query',
                'category' => 'laravel',
                'author' => 'raka',
                'days_ago' => 5,
                'views' => 1204,
                'body' => <<<'HTML'
<p>Masalah N+1 query terjadi ketika Anda mengambil N data dari database lalu melakukan satu query tambahan untuk setiap barisnya. Pada halaman daftar artikel, pola ini sering muncul saat mengakses relasi penulis dan kategori di dalam loop Blade.</p>
<h2>Mengenali Gejalanya</h2>
<p>Jika satu halaman dengan 10 artikel menghasilkan 21 query, kemungkinan besar Anda terkena N+1. Solusinya adalah eager loading, yaitu memuat relasi sedini mungkin dalam satu query tambahan.</p>
<pre><code>$posts = Post::with(['author', 'category'])
    -&gt;orderByDesc('created_at')
    -&gt;paginate(9);</code></pre>
<p>Dengan <code>with()</code>, Laravel mengambil semua penulis dan kategori yang dibutuhkan dalam dua query tambahan, bukan dua puluh. Hasilnya halaman lebih cepat dan beban database lebih ringan.</p>
<ul>
    <li>Gunakan eager loading untuk relasi yang benar-benar ditampilkan di view.</li>
    <li>Hindari lazy loading di dalam loop dengan memeriksa query log atau Clockwork.</li>
    <li>Manfaatkan <code>withCount()</code> untuk menghitung relasi tanpa memuat seluruh datanya.</li>
</ul>
<p>Kebiasaan kecil ini adalah salah satu peningkatan performa dengan dampak terbesar untuk aplikasi Laravel.</p>
HTML,
            ],
            [
                'title' => 'Form Request Validation: Bikin Validasi Controller Lebih Bersih',
                'category' => 'laravel',
                'author' => 'krisma',
                'days_ago' => 9,
                'views' => 673,
                'body' => <<<'HTML'
<p>Menulis aturan validasi langsung di controller memang cepat, tetapi lama-kelamaan method store dan update akan penuh oleh aturan yang sulit dibaca ulang. Form Request memindahkan tanggung jawab tersebut ke class tersendiri.</p>
<h2>Struktur Dasar</h2>
<p>Buat class dengan perintah <code>php artisan make:request StorePostRequest</code>, lalu isi method <code>authorize()</code> dan <code>rules()</code>. Laravel akan otomatis memvalidasi request sebelum masuk ke method controller.</p>
<pre><code>public function rules()
{
    return [
        'title' =&gt; ['required', 'string', 'max:255'],
        'slug' =&gt; ['required', 'unique:posts,slug'],
        'body' =&gt; ['required', 'string'],
    ];
}</code></pre>
<ul>
    <li>Aturan validasi bisa digunakan ulang di beberapa tempat.</li>
    <li>Pesan error dapat dibuat konsisten melalui method <code>messages()</code>.</li>
    <li>Controller kembali fokus pada alur bisnis, bukan detail input.</li>
</ul>
<p>Untuk halaman edit, gunakan <code>Rule::unique()->ignore($post->id)</code> agar slug milik artikel itu sendiri tidak dianggap duplikat.</p>
HTML,
            ],
            [
                'title' => 'Route Model Binding dengan Slug untuk URL yang Ramah SEO',
                'category' => 'laravel',
                'author' => 'dimas',
                'days_ago' => 14,
                'views' => 512,
                'body' => <<<'HTML'
<p>URL dengan angka ID memang praktis, tetapi kurang informatif. Dengan route model binding, Laravel dapat mencari model secara otomatis berdasarkan slug yang ada di URL.</p>
<h2>Dua Langkah Sederhana</h2>
<p>Pertama, tambahkan method <code>getRouteKeyName()</code> yang mengembalikan nama kolom unik, misalnya <code>slug</code>. Kedua, definisikan route dengan parameter yang sesuai.</p>
<pre><code>Route::get('/posts/{post:slug}', [PostController::class, 'show'])
    -&gt;name('posts.show');</code></pre>
<p>Jika slug tidak ditemukan, Laravel otomatis mengembalikan respons 404 tanpa kode tambahan di controller. Jangan lupa membuat kolom slug unik di database dan menghasilkan slug secara konsisten dengan package seperti Eloquent Sluggable.</p>
<p>Kombinasi slug yang deskriptif dan route model binding membuat URL mudah dibagikan sekaligus menjaga controller tetap ringkas.</p>
HTML,
            ],
            [
                'title' => 'HTTP Request Lifecycle yang Perlu Diketahui Setiap Web Developer',
                'category' => 'web-programming',
                'author' => 'salsabila',
                'days_ago' => 3,
                'views' => 921,
                'body' => <<<'HTML'
<p>Setiap kali pengguna membuka halaman, sebuah request melewati beberapa lapisan sebelum akhirnya menjadi HTML. Memahami alur ini membantu kita mencari bug lebih cepat dan menulis kode yang lebih tepat tempat.</p>
<h2>Dari Browser ke Response</h2>
<ol>
    <li>Request masuk melalui web server lalu diteruskan ke <code>public/index.php</code>.</li>
    <li>Kernel HTTP memuat service provider dan middleware global.</li>
    <li>Router mencocokkan URL dengan route, lalu menjalankan middleware dan controller.</li>
    <li>Controller mengembalikan view atau respons JSON, kemudian middleware response memprosesnya.</li>
</ol>
<blockquote>Ketika bingung di mana sebuah logika seharusnya diletakkan, tanyakan: lapisan mana yang paling dekat dengan tanggung jawab tersebut?</blockquote>
<p>Middleware cocok untuk hal lintas potong seperti autentikasi dan keamanan, sedangkan validasi input lebih tepat berada di Form Request. Dengan pembagian yang jelas, kode terasa lebih terprediksi.</p>
HTML,
            ],
            [
                'title' => 'Memilih Antara MySQL dan PostgreSQL untuk Proyek Laravel Pertama',
                'category' => 'web-programming',
                'author' => 'raka',
                'days_ago' => 11,
                'views' => 458,
                'body' => <<<'HTML'
<p>Keduanya adalah database relasional yang matang dan didukung penuh oleh Laravel. Untuk proyek pertama, pilihan sering kali ditentukan oleh kenyamanan lingkungan pengembangan dan kebutuhan fitur.</p>
<h2>MySQL</h2>
<p>MySQL sangat umum di shared hosting dan mudah ditemukan di paket pengembangan lokal seperti Laragon atau XAMPP. Dokumentasi dan solusi masalahnya melimpah, membuatnya pilihan aman untuk pemula.</p>
<h2>PostgreSQL</h2>
<p>PostgreSQL unggul pada tipe data yang lebih kaya, dukungan JSON yang kuat, serta fitur analitik. Jika proyek Anda banyak berurusan dengan data semi-terstruktur, PostgreSQL layak dipertimbangkan.</p>
<ul>
    <li>Pilih yang paling Anda kuasai agar fokus tetap pada fitur aplikasi.</li>
    <li>Gunakan migrasi Laravel sehingga perpindahan database tidak perlu menulis ulang query.</li>
    <li>Hindari query mentah yang spesifik vendor jika tidak benar-benar perlu.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Panduan Git untuk Pemula: Commit Rapi, Branch Terstruktur',
                'category' => 'web-programming',
                'author' => 'dimas',
                'days_ago' => 17,
                'views' => 780,
                'body' => <<<'HTML'
<p>Git bukan sekadar alat menyimpan kode, tetapi catatan perjalanan proyek. Commit yang rapi memudahkan Anda dan orang lain memahami perubahan yang pernah dilakukan.</p>
<h2>Kebiasaan yang Membantu</h2>
<ul>
    <li>Buat commit kecil yang fokus pada satu perubahan logis.</li>
    <li>Gunakan pesan bergaya <em>imperative</em>, misalnya "Tambahkan filter kategori pada daftar artikel".</li>
    <li>Pisahkan pekerjaan baru ke branch fitur sebelum digabung ke <code>main</code>.</li>
</ul>
<pre><code>git checkout -b feature/filter-kategori
git add .
git commit -m "Tambahkan filter kategori pada daftar artikel"
git push -u origin feature/filter-kategori</code></pre>
<p>Kebiasaan ini akan sangat terasa saat Anda harus meninjau kembali perubahan lama atau melakukan <em>revert</em> ketika ada masalah.</p>
HTML,
            ],
            [
                'title' => 'REST API Sederhana dengan Laravel Resource Controller',
                'category' => 'web-programming',
                'author' => 'krisma',
                'days_ago' => 24,
                'views' => 634,
                'body' => <<<'HTML'
<p>Resource controller menyediakan kerangka method standar untuk operasi CRUD: index, store, show, update, dan destroy. Pola ini membuat struktur endpoint API mudah ditebak oleh tim frontend.</p>
<h2>Contoh Route</h2>
<pre><code>Route::apiResource('posts', ApiPostController::class);</code></pre>
<p>Di dalam controller, kembalikan data dengan status code yang sesuai. Gunakan <code>201</code> saat membuat resource baru, <code>200</code> untuk request berhasil, dan <code>422</code> ketika validasi gagal.</p>
<ul>
    <li>Gunakan API Resource untuk mengubah bentuk respons secara konsisten.</li>
    <li>Terapkan paginasi agar endpoint daftar tidak mengembalikan data berlebihan.</li>
    <li>Pisahkan route API dari route web di folder <code>routes</code>.</li>
</ul>
<p>Meski sederhana, konsistensi seperti ini sangat dihargai ketika proyek mulai besar dan dikerjakan lebih dari satu orang.</p>
HTML,
            ],
            [
                'title' => 'Prinsip Typography untuk Artikel Blog yang Nyaman Dibaca',
                'category' => 'web-design',
                'author' => 'salsabila',
                'days_ago' => 4,
                'views' => 1120,
                'body' => <<<'HTML'
<p>Artikel panjang yang sulit dibaca akan ditinggalkan pembaca, sebagus apa pun isinya. Typography adalah alat utama untuk menjaga kenyamanan membaca di layar.</p>
<h2>Hierarki yang Jelas</h2>
<p>Gunakan ukuran dan ketebalan font yang berbeda untuk judul, subjudul, dan isi. Beri jarak yang cukup antara elemen agar mata dapat beristirahat. Untuk isi artikel, lebar baris idealnya sekitar 60 sampai 75 karakter.</p>
<ul>
    <li>Font sans-serif yang tegas untuk antarmuka, font serif untuk isi artikel panjang.</li>
    <li>Line-height sekitar 1,7 sampai 1,9 untuk paragraf.</li>
    <li>Kontras warna teks dan latar harus memenuhi standar aksesibilitas.</li>
</ul>
<blockquote>Desain yang baik tidak terlihat, ia hanya membuat pembaca merasa nyaman dan ingin terus membaca.</blockquote>
<p>Dengan memperhatikan detail kecil ini, kualitas konten Anda akan terasa lebih profesional.</p>
HTML,
            ],
            [
                'title' => 'Membangun Sistem Warna dan Dark Mode dengan CSS Variables',
                'category' => 'web-design',
                'author' => 'krisma',
                'days_ago' => 8,
                'views' => 890,
                'body' => <<<'HTML'
<p>Dark mode bukan sekadar membalik warna hitam dan putih. Diperlukan sistem warna yang konsisten agar kedua tema tetap nyaman dibaca dan memiliki kontras yang baik.</p>
<h2>Mulai dari Variabel</h2>
<pre><code>:root {
    --surface: #ffffff;
    --text: #0f172a;
    --brand: #4f46e5;
}

[data-bs-theme="dark"] {
    --surface: #111827;
    --text: #e5e7eb;
    --brand: #a5b4fc;
}</code></pre>
<p>Dengan CSS variables, seluruh komponen cukup menggunakan <code>var(--surface)</code> dan otomatis menyesuaikan tema. Simpan preferensi pengguna di localStorage agar pilihan tema tidak hilang saat halaman dimuat ulang.</p>
<ul>
    <li>Hindari hitam pekat untuk latar dark mode, gunakan abu-abu kebiruan.</li>
    <li>Turunkan saturasi warna aksen di tema gelap.</li>
    <li>Uji perpindahan tema pada semua komponen, termasuk border dan bayangan.</li>
</ul>
HTML,
            ],
            [
                'title' => 'Mobile-First dengan Bootstrap 5: Checklist Sebelum Launching',
                'category' => 'web-design',
                'author' => 'salsabila',
                'days_ago' => 13,
                'views' => 540,
                'body' => <<<'HTML'
<p>Mayoritas pengunjung blog datang dari perangkat mobile. Pendekatan mobile-first memastikan pengalaman utama dirancang untuk layar kecil terlebih dahulu, lalu diperkaya untuk layar besar.</p>
<h2>Checklist Singkat</h2>
<ul>
    <li>Navigasi dapat dibuka dan ditutup dengan nyaman menggunakan satu tangan.</li>
    <li>Ukuran tombol minimal 44 piksel dan memiliki jarak yang cukup.</li>
    <li>Gambar menggunakan <code>img-fluid</code> serta atribut <code>loading="lazy"</code>.</li>
    <li>Tabel dibungkus <code>table-responsive</code> agar tidak merusak layout.</li>
    <li>Uji pada lebar 360, 768, dan 1280 piksel sebelum dianggap selesai.</li>
</ul>
<p>Bootstrap 5 menyediakan grid dan utilitas yang memadai, tetapi keputusan desain tetap ada di tangan Anda. Luangkan waktu untuk mencoba di perangkat nyata, bukan hanya mode responsif browser.</p>
HTML,
            ],
            [
                'title' => 'Micro-interaction Kecil yang Membuat Situs Terasa Lebih Hidup',
                'category' => 'web-design',
                'author' => 'raka',
                'days_ago' => 20,
                'views' => 702,
                'body' => <<<'HTML'
<p>Micro-interaction adalah animasi atau umpan balik kecil ketika pengguna berinteraksi dengan antarmuka. Contohnya perubahan warna tombol saat diarahkan kursor, transisi kartu, atau notifikasi saat tautan berhasil disalin.</p>
<h2>Prinsip yang Perlu Dijaga</h2>
<ul>
    <li>Cepat: durasi 150 sampai 300 milidetik sudah cukup terasa.</li>
    <li>Bermakna: animasi harus menjelaskan perubahan keadaan, bukan sekadar hiasan.</li>
    <li>Menghormati preferensi pengguna dengan <code>prefers-reduced-motion</code>.</li>
</ul>
<pre><code>.post-card {
    transition: transform .25s ease, box-shadow .25s ease;
}
.post-card:hover {
    transform: translateY(-4px);
}</code></pre>
<p>Detail kecil seperti ini memberikan kesan kualitas tanpa mengorbankan performa.</p>
HTML,
            ],
            [
                'title' => 'Menyusun Portofolio Developer yang Dilihat Recruiter dalam 30 Detik',
                'category' => 'karier-produktivitas',
                'author' => 'krisma',
                'days_ago' => 6,
                'views' => 1530,
                'body' => <<<'HTML'
<p>Recruiter biasanya memindai portofolio dengan cepat. Dalam hitungan detik mereka ingin tahu siapa Anda, apa yang bisa Anda kerjakan, dan bagaimana cara melihat hasilnya.</p>
<h2>Elemen Wajib</h2>
<ul>
    <li>Headline jelas yang menyebutkan peran dan teknologi utama Anda.</li>
    <li>Dua sampai empat proyek terbaik, bukan semua proyek yang pernah dibuat.</li>
    <li>Untuk setiap proyek: masalah, solusi, teknologi, dan tautan kode atau demo.</li>
    <li>Kontak yang mudah ditemukan, terutama email dan LinkedIn.</li>
</ul>
<blockquote>Proyek sederhana yang dijelaskan dengan baik lebih meyakinkan daripada banyak repositori tanpa konteks.</blockquote>
<p>Karena proyek Laravel tidak selalu bisa dijalankan di GitHub Pages, sediakan halaman studi kasus statis yang merangkum fitur, arsitektur, dan tangkapan layar aplikasi.</p>
HTML,
            ],
            [
                'title' => 'Cara Menulis Studi Kasus Proyek untuk Lamaran Kerja',
                'category' => 'karier-produktivitas',
                'author' => 'salsabila',
                'days_ago' => 12,
                'views' => 967,
                'body' => <<<'HTML'
<p>Studi kasus membantu recruiter memahami cara berpikir Anda, bukan hanya hasil akhirnya. Struktur yang baik membuat proyek biasa terlihat jauh lebih meyakinkan.</p>
<h2>Kerangka Sederhana</h2>
<ol>
    <li><strong>Latar belakang:</strong> masalah apa yang ingin diselesaikan.</li>
    <li><strong>Solusi:</strong> fitur utama dan alasan desainnya.</li>
    <li><strong>Arsitektur:</strong> model data, alur request, dan keputusan teknis penting.</li>
    <li><strong>Hasil:</strong> tangkapan layar serta cara menjalankan proyek secara lokal.</li>
</ol>
<p>Gunakan bahasa yang spesifik. Daripada menulis "menggunakan Laravel", jelaskan bahwa Anda memakai Form Request untuk validasi, policy untuk otorisasi, dan eager loading untuk mencegah N+1 query.</p>
HTML,
            ],
            [
                'title' => 'Rutinitas Belajar Mandiri Tanpa Burnout untuk Junior Developer',
                'category' => 'karier-produktivitas',
                'author' => 'dimas',
                'days_ago' => 19,
                'views' => 611,
                'body' => <<<'HTML'
<p>Belajar pemrograman secara mandiri sering membuat kita merasa tertinggal. Media sosial dipenuhi pencapaian orang lain, sementara daftar topik yang harus dipelajari terasa tidak ada habisnya.</p>
<h2>Belajar Berbasis Proyek</h2>
<p>Cara paling efektif adalah belajar sambil menyelesaikan proyek nyata. Ketika menemukan kebingungan, cari jawabannya tepat saat dibutuhkan agar pengetahuan menempel pada konteks.</p>
<ul>
    <li>Targetkan sesi belajar fokus 45 menit dengan jeda istirahat.</li>
    <li>Catat satu hal baru setiap hari, sekecil apa pun.</li>
    <li>Luangkan waktu untuk merapikan kode lama sebagai bentuk review.</li>
</ul>
<p>Konsistensi jauh lebih penting daripada intensitas sesekali. Rayakan kemajuan kecil dan ingat bahwa setiap developer pernah menjadi pemula.</p>
HTML,
            ],
            [
                'title' => 'Kenapa Saya Memilih Laravel sebagai Framework Utama',
                'category' => 'personal',
                'author' => 'krisma',
                'days_ago' => 7,
                'views' => 1320,
                'body' => <<<'HTML'
<p>Pertama kali belajar PHP, saya menulis semuanya dari nol: koneksi database, query manual, hingga validasi form. Semua berjalan, tetapi semakin besar proyeknya semakin sulit dirawat.</p>
<h2>Ekosistem yang Matang</h2>
<p>Laravel menawarkan banyak hal yang saya butuhkan tanpa harus memasang terlalu banyak library tambahan: Eloquent ORM, migrasi, validasi, autentikasi, antrean job, dan sistem testing. Dokumentasinya juga rapi dan mudah diikuti.</p>
<blockquote>Framework terbaik bukan yang paling populer, melainkan yang membuat Anda produktif dan tetap menikmati proses membangun.</blockquote>
<p>Yang paling saya sukai adalah komunitasnya. Hampir setiap masalah yang saya alami sudah pernah dibahas, sehingga waktu lebih banyak saya gunakan untuk membangun fitur.</p>
HTML,
            ],
            [
                'title' => 'Catatan Refactoring Proyek Lama Menjadi Lebih Terstruktur',
                'category' => 'personal',
                'author' => 'krisma',
                'days_ago' => 16,
                'views' => 845,
                'body' => <<<'HTML'
<p>Proyek blog yang saya bangun saat awal belajar Laravel dulu semua logikanya berada di route dan controller. Ketika saya buka kembali, banyak hal yang perlu dirapikan: validasi tersebar, upload gambar tidak konsisten, dan query berulang di dalam view.</p>
<h2>Apa yang Saya Ubah</h2>
<ul>
    <li>Memindahkan validasi ke Form Request dan otorisasi ke Policy.</li>
    <li>Menggunakan eager loading serta filter yang dikelompokkan dengan benar.</li>
    <li>Menambahkan factory dan seeder agar proyek mudah dijalankan ulang.</li>
    <li>Mendesain ulang antarmuka dengan Bootstrap 5 dan dukungan dark mode.</li>
</ul>
<p>Refactoring bukan tentang menulis ulang semuanya, melainkan memperbaiki bagian yang paling menghambat perawatan. Proyek lama justru menjadi bahan belajar terbaik karena kita memahami konteks setiap keputusan.</p>
HTML,
            ],
            [
                'title' => 'Target dan Pelajaran Selama Satu Tahun Belajar Web Development',
                'category' => 'personal',
                'author' => 'dimas',
                'days_ago' => 26,
                'views' => 590,
                'body' => <<<'HTML'
<p>Setahun pertama belajar web development mengajarkan saya bahwa kemajuan tidak selalu terlihat setiap hari. Namun ketika melihat kembali proyek-proyek yang pernah dibuat, perbedaannya terasa nyata.</p>
<h2>Tiga Pelajaran Penting</h2>
<ol>
    <li><strong>Fondasi lebih berharga daripada framework.</strong> Memahami HTTP, database, dan JavaScript dasar memudahkan kita belajar alat apa pun.</li>
    <li><strong>Kode ditulis untuk dibaca.</strong> Nama variabel yang jelas dan fungsi yang kecil menghemat banyak waktu.</li>
    <li><strong>Bagikan pekerjaan.</strong> Menulis dokumentasi dan studi kasus membantu orang lain memahami nilai proyek kita.</li>
</ol>
<p>Tahun berikutnya saya ingin lebih fokus pada pengujian otomatis dan performa aplikasi. Perjalanan masih panjang, dan itu bagian yang menyenangkan.</p>
HTML,
            ],
        ];

        foreach ($posts as $item) {
            $author = $users->get($item['author']) ?? $users->first();
            $category = $categories->get($item['category']) ?? $categories->first();
            $date = now()->subDays($item['days_ago'])->setTime(9, 30);

            $post = Post::firstOrCreate(
                ['title' => $item['title']],
                [
                    'category_id' => $category->id,
                    'user_id' => $author->id,
                    'excerpt' => Post::makeExcerpt($item['body']),
                    'body' => $item['body'],
                    'views' => $item['views'],
                    'published_at' => $date,
                ]
            );

            if ($post->wasRecentlyCreated) {
                $post->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
            }
        }

        // Artikel tambahan dari factory untuk variasi data dan pagination.
        $authorList = $users->values();
        $categoryList = $categories->values();

        for ($i = 0; $i < 12; $i++) {
            $date = now()->subDays(30 + ($i * 4))->setTime(10, 0);

            $post = Post::factory()->create([
                'user_id' => $authorList->random()->id,
                'category_id' => $categoryList->random()->id,
                'published_at' => $date,
            ]);

            $post->forceFill(['created_at' => $date, 'updated_at' => $date])->saveQuietly();
        }
    }
}
