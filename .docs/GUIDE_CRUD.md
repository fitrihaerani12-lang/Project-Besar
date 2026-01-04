# Panduan Implementasi Fitur CRUD (Admin & User)

Dokumen ini berisi panduan langkah-demi-langkah untuk menambahkan fitur CRUD (Create, Read, Update, Delete) baru ke dalam proyek `heyrashop`, dengan pemisahan akses untuk **Admin** dan **User**.

Sebagai contoh kasus, panduan ini menggunakan fitur **"Produk"** (Barang/Katalog).

---

## 1. Persiapan Database (Model & Migration)

Langkah pertama adalah menyiapkan tabel database dan model representasinya.

1.  **Buat Model dan Migration:**
    Jalankan perintah berikut di terminal:
    ```bash
    php artisan make:model Product -m
    ```

2.  **Edit Migration:**
    Buka file migration yang baru dibuat di `database/migrations/xxxx_xx_xx_xxxxxx_create_products_table.php`.
    Tambahkan kolom yang dibutuhkan:
    ```php
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
    ```

3.  **Edit Model:**
    Buka `app/Models/Product.php` dan tambahkan properti `$fillable` agar data bisa disimpan:
    ```php
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
    ```

4.  **Jalankan Migrasi:**
    ```bash
    php artisan migrate
    ```

---

## 2. Membuat Controller

Kita akan memisahkan logic untuk Admin dan User agar lebih rapi dan aman.

### A. Admin Controller (CRUD Lengkap)
1.  Buat controller khusus admin:
    ```bash
    php artisan make:controller Admin/ProductController --resource
    ```
    *Note: Folder `Admin` akan otomatis dibuat di dalam `app/Http/Controllers` jika belum ada.*

2.  Implementasikan logic CRUD (index, create, store, edit, update, destroy) di dalam file `app/Http/Controllers/Admin/ProductController.php`.

### B. User Controller (Katalog/View Only atau User Specific CRUD)
1.  Buat controller khusus user:
    ```bash
    php artisan make:controller User/ProductController --resource
    ```
2.  Implementasikan logic yang sesuai hak akses user (misalnya hanya `index` dan `show` untuk melihat katalog) di dalam file `app/Http/Controllers/User/ProductController.php`.

---

## 3. Menambahkan Routes

Daftarkan controller yang sudah dibuat ke dalam `routes/web.php` dengan memanfaatkan grouping role yang sudah ada.

Buka `routes/web.php` dan tambahkan:

```php
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\User\ProductController as UserProductController;

// ... route auth lainnya ...

Route::middleware(['auth', 'verified'])->group(function () {

    // --- AREA ADMIN ---
    // Tambahkan pengecekan role di middleware atau di dalam controller
    Route::prefix('admin')->name('admin.')->group(function () {
         Route::resource('products', AdminProductController::class);
    });

    // --- AREA USER ---
    Route::prefix('user')->name('user.')->group(function () {
         Route::resource('products', UserProductController::class);
    });

});
```
*Tips: Pastikan middleware pengecekan role terpasang dengan benar (bisa menggunakan custom middleware `CheckRole` yang kita bahas sebelumnya atau pengecekan manual).*

---

## 4. Membuat Views (Tampilan)

Pisahkan file view agar desain Admin dan User tidak tercampur.

### A. Struktur Folder
Buatlah struktur folder seperti berikut di dalam `resources/views/`:

```
resources/views/
├── admin/
│   └── products/
│       ├── index.blade.php   (Tabel daftar barang)
│       ├── create.blade.php  (Form tambah barang)
│       └── edit.blade.php    (Form edit barang)
├── user/
│   └── products/
│       ├── index.blade.php   (Katalog barang grid view)
│       └── show.blade.php    (Detail barang)
```

### B. Contoh Isi View
Gunakan layout utama `x-app-layout` agar konsisten.

**Contoh `resources/views/admin/products/index.blade.php`:**
```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Tombol Tambah -->
                <a href="{{ route('admin.products.create') }}" class="btn-primary mb-4">Tambah Produk</a>

                <!-- Tabel Produk Disini -->
            </div>
        </div>
    </div>
</x-app-layout>
```

---

## 5. Ringkasan Workflow

1.  **Buat Fitur**: `Model` + `Migration`.
2.  **Buat Logic**: `Admin Controller` & `User Controller`.
3.  **Hubungkan**: Daftarkan di `routes/web.php`.
4.  **Tampilkan**: Buat file `.blade.php` di folder `resources/views/admin/...` dan `resources/views/user/...`.
p
## 6. Roadmap

1. Bikin konsepan seluruh fitur yang ada pada user dan admin
2. Rute per fitur, controller per fitur, view per fitur
