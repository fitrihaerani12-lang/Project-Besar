@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Kategori Produk</h3>
            <p class="text-secondary mb-0">Kelola kategori dan organisasi produk Anda.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Kategori
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase border-0 fw-bold">ID</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold">Nama Kategori</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-center">Jumlah Produk</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-end">Dibuat</th>
                            <th class="pe-4 py-3 small text-uppercase border-0 fw-bold text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark">#{{ $category->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center py-1">
                                        <div class="avatar-circle bg-warning bg-opacity-10 text-warning me-3 rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $category->nama }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border fw-medium px-3 py-2">
                                        {{ $category->products->count() }} produk
                                    </span>
                                </td>
                                <td class="text-end text-muted small fw-medium">
                                    {{ $category->created_at->format('d M Y') }}
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-light text-secondary border hover-shadow" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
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
                                        <i class="fas fa-folder-open fa-3x"></i>
                                    </div>
                                    <p class="text-secondary mb-3 fw-medium">Tidak ada kategori tersedia.</p>
                                    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary shadow-sm">
                                        <i class="fas fa-plus me-1"></i> Buat Kategori Pertama
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
            <div class="card-footer bg-white border-top-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection