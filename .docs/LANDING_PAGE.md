# Dokumentasi Landing Page - Heyra Trip

Dokumen ini menjelaskan detail teknis dan desain dari landing page "Heyra Trip", sebuah platform e-commerce untuk pakaian thrift Asia.

## 1. Ikhtisar
Landing page ini dirancang untuk memberikan kesan pertama yang menarik dan modern kepada pengunjung. Menggunakan kombinasi warna gelap (Dark Mode style) dan aksen kuning cerah untuk menciptakan estetika yang premium dan energik.

- **Judul Website**: Heyra Trip
- **Tema**: Asian Thrift Fashion (Streetwear Jepang & Korea)
- **Lokasi File**: `resources/views/landing_page/index.blade.php`

## 2. Struktur Kode & Teknologi

### Teknologi yang Digunakan
- **Laravel Blade**: Untuk templating dan logika sisi server (seperti auth checking).
- **Tailwind CSS**: Untuk styling utility-first yang cepat dan responsif.
- **Alpine.js** (via CDN atau script inline): Digunakan untuk interaktivitas sederhana seperti Menu Mobile (Toggle).
- **Vite**: Untuk build tools aset CSS/JS.

### Struktur Halaman
Halaman `index.blade.php` dibagi menjadi beberapa bagian utama:

1.  **Navbar (`<nav>`)**:
    -   **Logo**: Teks "Heyra Trip" dengan aksen warna kuning.
    -   **Menu Desktop**: Link ke Home, Catalog, About.
    -   **Auth Links**:
        -   Jika pengguna **belum login**: Menampilkan tombol "Log in" dan "Register".
        -   Jika pengguna **sudah login**: Menampilkan link ke "Dashboard".
    -   **Mobile Menu**: Tombol hamburger yang membuka menu dropdown di layar kecil.

2.  **Hero Section**:
    -   Background image full-width dengan overlay gradient gelap.
    -   Headline besar dan deskriptif.
    -   **Call to Action (CTA)**:
        -   "Start Shopping" -> Mengarah ke halaman Login (`route('login')`).
        -   "Learn More" -> Scroll ke bagian fitur (`#about`).

3.  **Why Choose Us (Features)**:
    -   Menampilkan 3 keunggulan utama: Imported Quality, Affordable Prices, Sustainable Choice.
    -   Menggunakan ikon SVG sederhana.

4.  **Featured Collections**:
    -   Grid layout responsif (1 kolom di HP, 4 kolom di Desktop).
    -   Menampilkan preview produk pakaian thrift dengan harga.
    -   Efek hover zoom pada gambar untuk interaktivitas.

5.  **Newsletter**:
    -   Bagian ajakan berlangganan email dengan desain card yang menonjol.

6.  **Footer**:
    -   Copyright dan link sosial media template.

## 3. Konfigurasi Routing
Perubahan pada routing dilakukan di file `routes/web.php` untuk mengakomodasi struktur baru.

```php
// Route Utama Landing Page
Route::get('/', function () {
    return view('landing_page.index');
});

// Route Dashboard User (dipisahkan dari landing page)
Route::get('/dashboard', function () {
    return view('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
```

## 4. Aset Gambar
Saat ini gambar menggunakan placeholder berkualitas tinggi dari **Unsplash** untuk tujuan demonstrasi.
- **Hero Background**: Fashion vintage/streetwear.
- **Product Images**: Contoh pakaian pria dan wanita gaya Asia.

## 5. Cara Pengembangan Lebih Lanjut
Untuk memodifikasi halaman ini:
1.  Edit file `resources/views/landing_page/index.blade.php`.
2.  Jika mengubah class Tailwind, jalankan `npm run dev` untuk hot-reload atau `npm run build` untuk produksi.
