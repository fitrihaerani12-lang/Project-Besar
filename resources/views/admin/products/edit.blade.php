@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Edit Produk</h4>
            <p class="text-secondary small mb-0">Perbarui informasi produk dan stok.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            {{-- Main Form --}}
            <div class="col-lg-8">
                <div class="card border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Informasi Produk</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label for="nama" class="form-label fw-medium">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama"
                                name="nama" value="{{ old('nama', $product->nama) }}" placeholder="Contoh: Kemeja Casual">
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-medium">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id"
                                name="category_id">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="harga" class="form-label fw-medium">
                                    Harga (Rp) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary">Rp</span>
                                    <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                        id="harga" name="harga" value="{{ old('harga', $product->harga) }}" min="0">
                                    @error('harga')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="stok" class="form-label fw-medium">
                                    Stok <span class="text-danger">*</span>
                                </label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok"
                                    name="stok" value="{{ old('stok', $product->stok) }}" min="0">
                                @error('stok')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="deskripsi" class="form-label fw-medium">Deskripsi Produk</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi"
                                name="deskripsi" rows="5"
                                placeholder="Deskripsi detail tentang produk...">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                {{-- Image Upload --}}
                <div class="card border-0 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold">Gambar Produk</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <label class="form-label fw-medium mb-2 d-block text-start">Gambar Saat Ini:</label>
                            @if($product->gambar)
                                <img src="{{ asset('storage/products/' . $product->gambar) }}"
                                    class="img-fluid rounded shadow-sm border"
                                    style="max-height: 200px; width: 100%; object-fit: cover;">
                            @else
                                <div class="bg-light rounded p-4 text-center border">
                                    <i class="fas fa-image text-muted fa-2x"></i>
                                    <p class="small text-muted mb-0 mt-2">Belum ada gambar</p>
                                </div>
                            @endif
                        </div>

                        <div class="text-center">
                            <label for="image-input" style="cursor: pointer;" class="d-block w-100">
                                <div id="placeholder-icon"
                                    class="border border-2 border-dashed rounded p-3 bg-light hover-bg-gray transition-all">
                                    <i class="fas fa-camera text-secondary mb-2 d-block"></i>
                                    <span class="text-dark small fw-medium">Ganti Gambar</span>
                                </div>
                            </label>
                            <input type="file" id="image-input" class="d-none @error('gambar') is-invalid @enderror"
                                name="gambar" accept="image/*" onchange="previewImage()">
                            @error('gambar')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div id="new-image-preview" class="mt-3" style="display: none;">
                                <p class="small text-muted mb-2 fw-medium text-start">Preview Gambar Baru:</p>
                                <img id="preview-img" src="#" class="img-fluid rounded shadow-sm w-100"
                                    style="max-height: 200px; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="card border-0">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary w-100 mb-2 py-2 fw-medium">
                            <i class="fas fa-save me-2"></i> Update Produk
                        </button>
                        <a href="{{ route('admin.products.index') }}"
                            class="btn btn-light w-100 py-2 border text-secondary">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage() {
            const input = document.querySelector('#image-input');
            const preview = document.querySelector('#preview-img');
            const previewContainer = document.querySelector('#new-image-preview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <style>
        .hover-bg-gray:hover {
            background-color: #e9ecef !important;
        }

        .transition-all {
            transition: all 0.2s ease;
        }

        .border-dashed {
            border-style: dashed !important;
        }
    </style>
@endsection