# CHANGELOG

Semua perubahan penting pada project HeyRaShop akan didokumentasikan di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/id/1.0.0/),
dan project ini mengikuti [Semantic Versioning](https://semver.org/lang/id/).

---

## [Unreleased] - 2025-12-24

### 🐛 Bug Fixes

#### Bug #1: Database Connection Error
- **Masalah:** Aplikasi tidak dapat terhubung ke database MySQL, menyebabkan error 500 pada semua halaman
- **Error Message:** `SQLSTATE[HY000] [2002] No connection could be made because the target machine actively refused it`
- **Root Cause:** Konfigurasi `.env` menggunakan MySQL tetapi MySQL service tidak berjalan
- **Solusi:** Mengubah konfigurasi database dari MySQL ke SQLite
- **File yang Diubah:** `.env`
- **Perubahan:**
  ```diff
  - DB_CONNECTION=mysql
  - DB_HOST=127.0.0.1
  - DB_PORT=3306
  - DB_DATABASE=heyrashop
  - DB_USERNAME=root
  - DB_PASSWORD=
  + DB_CONNECTION=sqlite
  + # DB_HOST=127.0.0.1
  + # DB_PORT=3306
  + # DB_DATABASE=heyrashop
  + # DB_USERNAME=root
  + # DB_PASSWORD=
  ```
- **Dampak:** Semua halaman sekarang dapat diakses dengan normal

#### Bug #2: Missing Role Column Error
- **Masalah:** Registrasi user gagal dengan SQL error
- **Error Message:** `SQLSTATE[HY000]: General error: 1 table users has no column named role`
- **Root Cause:** Tabel `users` tidak memiliki kolom `role` meskipun `RegisteredUserController` mencoba menyimpan nilai role
- **Solusi:** Membuat migration baru untuk menambahkan kolom `role` ke tabel `users`
- **File yang Dibuat:** `database/migrations/2025_12_23_194525_add_role_column_to_users_table.php`
- **Migration Code:**
  ```php
  Schema::table('users', function (Blueprint $table) {
      $table->enum('role', ['admin', 'user'])
            ->default('user')
            ->after('remember_token');
  });
  ```
- **Dampak:** User sekarang dapat melakukan registrasi dengan sukses

### ✅ Verified Features

Setelah perbaikan, fitur-fitur berikut telah diverifikasi berfungsi dengan baik:

- ✅ **Login Page** - Halaman login dapat diakses di `/login`
- ✅ **Register Page** - Halaman registrasi dapat diakses di `/register`
- ✅ **User Registration** - User dapat melakukan registrasi dengan sukses
- ✅ **User Login** - User dapat login dengan credentials yang benar
- ✅ **User Logout** - User dapat logout dan session dihapus dengan benar
- ✅ **Session Management** - Session tersimpan dan terbaca dengan baik
- ✅ **Role Assignment** - Role 'user' otomatis diberikan saat registrasi
- ✅ **Password Hashing** - Password di-hash dengan aman menggunakan bcrypt
- ✅ **Redirect After Login** - User otomatis redirect ke dashboard setelah login
- ✅ **Redirect After Register** - User otomatis redirect ke dashboard setelah registrasi

### 📝 Technical Details

**Database:**
- Engine: SQLite
- File: `database/database.sqlite`
- Size: 86KB

**Migrations Status:**
```
✓ 0001_01_01_000000_create_users_table
✓ 0001_01_01_000001_create_cache_table
✓ 0001_01_01_000002_create_jobs_table
✓ 2025_12_23_194525_add_role_column_to_users_table
```

**Testing Data:**
- Test User: John Doe
- Test Email: john@test.com
- Role: user

---

## 🚀 Cara Menjalankan Project

### Prasyarat

Pastikan sistem Anda sudah terinstall:

- **PHP** >= 8.2
- **Composer** (latest version)
- **Node.js** & **npm** (untuk frontend assets)
- **Git** (untuk version control)

### Langkah-Langkah Instalasi

#### 1. Clone Repository (jika belum)

```bash
git clone <repository-url>
cd heyrashop
```

#### 2. Install Dependencies

**Install PHP dependencies:**
```bash
composer install
```

**Install Node.js dependencies:**
```bash
npm install
```

#### 3. Setup Environment

**Copy file .env:**
```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

**Generate Application Key:**
```bash
php artisan key:generate
```

**Pastikan konfigurasi database di `.env` sudah benar:**
```env
DB_CONNECTION=sqlite
SESSION_DRIVER=database
```

#### 4. Setup Database

**Buat file database SQLite (jika belum ada):**
```bash
# Windows PowerShell
New-Item database\database.sqlite -ItemType File

# Linux/Mac
touch database/database.sqlite
```

**Jalankan migrations:**
```bash
php artisan migrate
```

**Output yang diharapkan:**
```
INFO  Running migrations.
2025_12_23_194525_add_role_column_to_users_table  24.26ms DONE
```

#### 5. Build Frontend Assets

**Development mode:**
```bash
npm run dev
```

**Production build:**
```bash
npm run build
```

#### 6. Jalankan Server

**Start Laravel development server:**
```bash
php artisan serve
```

Server akan berjalan di: **http://127.0.0.1:8000**

#### 7. Akses Aplikasi

Buka browser dan akses:
- **Homepage:** http://127.0.0.1:8000
- **Login:** http://127.0.0.1:8000/login
- **Register:** http://127.0.0.1:8000/register

---

## 🧪 Testing Login & Register

### Test Registrasi

1. Buka http://127.0.0.1:8000/register
2. Isi form dengan data:
   - **Name:** Test User
   - **Email:** test@example.com
   - **Password:** password123
   - **Confirm Password:** password123
3. Klik tombol **Register**
4. Anda akan otomatis login dan redirect ke dashboard

### Test Login

1. Logout dari dashboard (klik nama user > Log Out)
2. Buka http://127.0.0.1:8000/login
3. Isi form dengan data:
   - **Email:** test@example.com
   - **Password:** password123
4. Klik tombol **Log in**
5. Anda akan redirect ke dashboard

---

## 🔧 Troubleshooting

### Error: "Base table or view not found"

**Solusi:**
```bash
php artisan migrate:fresh
```

### Error: "Permission denied" saat membuat database.sqlite

**Solusi (Linux/Mac):**
```bash
chmod -R 755 database/
chmod 664 database/database.sqlite
```

### Frontend assets tidak ter-load

**Solusi:**
```bash
npm run build
php artisan optimize:clear
```

### Session error

**Solusi:**
```bash
php artisan cache:clear
php artisan config:clear
php artisan session:table
php artisan migrate
```

---

## 📋 Quick Start Commands

Untuk menjalankan project dengan cepat:

```bash
# Install semua dependencies
composer install && npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
touch database/database.sqlite
php artisan migrate

# Build assets
npm run build

# Start server
php artisan serve
```

Kemudian buka http://127.0.0.1:8000 di browser.

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Laravel Breeze Documentation](https://laravel.com/docs/starter-kits#breeze)
- [SQLite Documentation](https://www.sqlite.org/docs.html)

---

## 👥 Contributors

- **Antigravity AI** - Initial bug fixes and documentation (2025-12-24)

---

## 📝 Notes

- Database menggunakan SQLite untuk kemudahan development
- Untuk production, disarankan menggunakan MySQL atau PostgreSQL
- Semua password di-hash menggunakan bcrypt
- Session driver menggunakan database
- Default role untuk user baru adalah 'user'
- Email verification belum diaktifkan (bisa diaktifkan jika diperlukan)

---

**Last Updated:** 2025-12-24 03:28:00 WIB
