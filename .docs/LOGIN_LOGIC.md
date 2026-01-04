# Dokumentasi Logika Login (Admin & User)

Dokumen ini menjelaskan bagaimana sistem membedakan dan mengarahkan pengguna (Admin vs User) setelah mereka berhasil login.

---

## 1. Konsep Dasar

Login menggunakan satu pintu masuk (Single Entry Point), yaitu form login standar Laravel Breeze. Sistem tidak membedakan form login untuk admin atau user di awal. Pembedaan terjadi **setelah** verifikasi kredensial (email & password) berhasil.

*   **URL Login**: `/login` (Sama untuk semua)
*   **Database**: Tabel `users` memiliki kolom `role` (`enum: 'admin', 'user'`).

## 2. Alur Proses (Flow)

1.  **Input**: User memasukkan email dan password di `/login`.
2.  **Autentikasi**: Laravel memverifikasi data ke database.
3.  **Pengecekan Role**:
    *   Jika sukses login, controller memeriksa kolom `role` pada user yang sedang aktif (`Auth::user()->role`).
4.  **Redirection (Pengalihan)**:
    *   Jika **Role = Admin** -> Redirect ke `/admin/dashboard`.
    *   Jika **Role = User** -> Redirect ke `/user/dashboard`.

---

## 3. Implementasi Kode

### A. Controller (`AuthenticatedSessionController.php`)

Logika utama terletak pada method `store`.

```php
// app/Http/Controllers/Auth/AuthenticatedSessionController.php

public function store(LoginRequest $request): RedirectResponse
{
    // 1. Validasi & Autentikasi User
    $request->authenticate();

    // 2. Regenerasi Session (Keamanan)
    $request->session()->regenerate();

    // 3. LOGIKA REDIRECT BERDASARKAN ROLE
    // Cek apakah user yang login memiliki role 'admin'
    if ($request->user()->role === 'admin') {
        // Jika ya, arahkan ke route dashboard admin
        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    // Jika bukan admin (berarti user biasa), arahkan ke dashboard user
    return redirect()->intended(route('user.dashboard', absolute: false));
}
```

### B. Routes (`web.php`)

Kita mendefinisikan URL tujuan redirection di file routing.

```php
// routes/web.php

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Route untuk Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard'); // <- Nama route ini dipanggil di controller

    // Route untuk User
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard'); // <- Nama route ini dipanggil di controller
});
```

### C. Database Migration

Kolom `role` ditambahkan ke tabel `users` untuk menyimpan status hak akses.

```php
// Database Migration
Schema::table('users', function (Blueprint $table) {
    // Menambahkan kolom enum 'role' dengan default 'user'
    $table->enum('role', ['admin', 'user'])->default('user')->after('remember_token');
});
```

---

## 4. Keamanan

Meskipun redirect sudah memisahkan halaman tujuan, kita tetap perlu memastikan User tidak bisa mengakses halaman Admin secara paksa (misal: mengetik manual URL `/admin/dashboard`).

Saat ini proteksi hanya sebatas redirection. Untuk keamanan penuh, disarankan menggunakan **Middleware**.

**Rekomendasi Tambahan (Next Step):**
Buat Middleware `RoleCheck` untuk memblokir akses jika role tidak sesuai.

Contoh konsep middleware:
```php
public function handle($request, Closure $next, $role)
{
    if ($request->user()->role !== $role) {
        abort(403); // Akses Ditolak
    }
    return $next($request);
}
```
*Dokumentasi ini mencakup logika yang saat ini terimplementasi di sistem `heyrashop`.*
