@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Tambah Kategori</h3>
            <p class="text-secondary mb-0">Buat kategori baru untuk mengorganisir produk.</p>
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
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="nama" class="form-label small text-uppercase fw-bold text-secondary">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                                name="nama" value="{{ old('nama') }}" placeholder="Contoh: Elektronik" autofocus>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text text-muted small mt-2">
                                <i class="fas fa-info-circle me-1"></i> Nama kategori harus unik dan mudah dikenali
                                pelanggan.
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.categories.index') }}"
                                class="btn btn-light text-secondary border fw-medium px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                                <i class="fas fa-save me-2"></i> Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-warning bg-opacity-10 mb-4 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Tips
                    </h6>
                    <ul class="list-unstyled mb-0 small text-dark">
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning mt-1 me-2"></i>
                            <span>Gunakan nama yang singkat, padat, dan jelas.</span>
                        </li>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning mt-1 me-2"></i>
                            <span>Hindari duplikasi nama kategori yang sudah ada untuk mencegah kebingungan.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="fas fa-check-circle text-warning mt-1 me-2"></i>
                            <span>Kategori yang tertata rapi membantu pelanggan menemukan produk lebih cepat.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection