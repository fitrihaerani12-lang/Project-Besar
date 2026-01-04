@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Edit Kategori</h3>
            <p class="text-secondary mb-0">Perbarui informasi kategori produk.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Informasi Kategori</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama" class="form-label small text-uppercase fw-bold text-secondary">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                                name="nama" value="{{ old('nama', $category->nama) }}" placeholder="Contoh: Elektronik"
                                autofocus>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-light border border-info border-start-4 text-secondary d-flex align-items-start mb-4 bg-white shadow-sm"
                            role="alert">
                            <i class="fas fa-info-circle text-info mt-1 me-3 fa-lg"></i>
                            <div>
                                <strong class="text-dark d-block mb-1">Info Penting</strong>
                                <p class="mb-0 small">
                                    Kategori ini digunakan oleh <strong>{{ $category->products->count() }} produk</strong>.
                                    Perubahan nama akan otomatis terupdate pada semua produk terkait.
                                </p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.categories.index') }}"
                                class="btn btn-light text-secondary border fw-medium px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                                <i class="fas fa-save me-2"></i> Update Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-danger bg-opacity-10 mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-danger mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>Zona Bahaya
                    </h6>
                    <p class="small text-danger mb-3">
                        Menghapus kategori akan mempengaruhi <strong>{{ $category->products->count() }} produk</strong> yang
                        terkait.
                        Produk tersebut akan menjadi tanpa kategori.
                    </p>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn btn-white text-danger w-100 border border-danger fw-bold hover-bg-danger">
                            <i class="fas fa-trash me-2"></i> Hapus Kategori
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-bg-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }
    </style>
@endsection