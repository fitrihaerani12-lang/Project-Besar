@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Manajemen Produk</h3>
            <p class="text-secondary mb-0">Kelola inventori dan katalog produk Anda.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Produk
        </a>
    </div>

    {{-- Search & Filter --}}
    <div class="card border-0 mb-4 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-6 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-secondary">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="keyword" class="form-control border-start-0 ps-0"
                            placeholder="Cari nama produk..." value="{{ request('keyword') }}">
                    </div>
                </div>
                <div class="col-md-4 col-lg-3">
                    <select name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-lg-2">
                    <button class="btn btn-dark w-100 fw-bold" type="submit">Filter</button>
                </div>
                <div class="col-md-2 col-lg-1">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-100" title="Reset">
                        <i class="fas fa-sync-alt"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Products Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase border-0 fw-bold">Produk</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold">Kategori</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold">Harga</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-center">Stok</th>
                            <th class="pe-4 py-3 small text-uppercase border-0 fw-bold text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center py-2">
                                        @if($product->gambar)
                                            <img src="{{ asset('storage/products/' . $product->gambar) }}" class="rounded shadow-sm"
                                                style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center text-secondary"
                                                style="width: 50px; height: 50px;">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                        <div class="ms-3">
                                            <div class="fw-bold text-dark">{{ $product->nama }}</div>
                                            <div class="small text-muted text-truncate" style="max-width: 200px;">
                                                {{ Str::limit(strip_tags($product->deskripsi), 50) }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($product->category)
                                        <span
                                            class="badge bg-light text-dark border fw-medium px-3 py-2">{{ $product->category->nama }}</span>
                                    @else
                                        <span class="small text-muted fst-italic">Tanpa Kategori</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    @if($product->stok <= 0)
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Habis</span>
                                    @elseif($product->stok <= 5)
                                        <span
                                            class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3">{{ $product->stok }}
                                            Tersisa</span>
                                    @else
                                        <span class="text-dark fw-bold">{{ $product->stok }}</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.products.edit', $product->id) }}"
                                            class="btn btn-sm btn-light text-secondary border hover-shadow" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Hapus produk ini? Tindakan ini tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light text-danger border hover-shadow"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted opacity-50 mb-2">
                                        <i class="fas fa-box-open fa-3x"></i>
                                    </div>
                                    <p class="text-secondary mb-3 fw-medium">Tidak ada produk ditemukan.</p>
                                    <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary shadow-sm">
                                        Buat Produk Baru
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($products->hasPages())
            <div class="card-footer bg-white border-top-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection