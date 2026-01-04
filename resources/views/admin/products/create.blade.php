@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Tambah Produk Baru</h3>
            <p class="text-secondary mb-0">Buat produk baru untuk ditambahkan ke katalog</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            {{-- Main Form --}}
            <div class="col-lg-8">
                <div class="card border-0 mb-4 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom border-light">
                        <h6 class="mb-0 fw-bold text-dark">Informasi Produk</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label for="nama" class="form-label fw-bold small text-uppercase text-secondary">
                                Nama Produk <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                class="form-control @error('nama') is-invalid @enderror" 
                                id="nama"
                                name="nama" 
                                value="{{ old('nama') }}" 
                                placeholder="Contoh: Kemeja Casual"
                                autofocus>
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="category_id" class="form-label fw-bold small text-uppercase text-secondary">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('category_id') is-invalid @enderror" 
                                id="category_id"
                                name="category_id">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                                <label for="harga" class="form-label fw-bold small text-uppercase text-secondary">
                                    Harga (Rp) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-secondary border-end-0">Rp</span>
                                    <input type="number" 
                                        class="form-control border-start-0 @error('harga') is-invalid @enderror" 
                                        id="harga"
                                        name="harga" 
                                        value="{{ old('harga') }}" 
                                        placeholder="0"
                                        min="0">
                                    @error('harga')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="stok" class="form-label fw-bold small text-uppercase text-secondary">
                                    Stok <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                    class="form-control @error('stok') is-invalid @enderror" 
                                    id="stok"
                                    name="stok" 
                                    value="{{ old('stok') }}" 
                                    placeholder="0"
                                    min="0">
                                @error('stok')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="deskripsi" class="form-label fw-bold small text-uppercase text-secondary">Deskripsi Produk</label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                id="deskripsi"
                                name="deskripsi" 
                                rows="5" 
                                placeholder="Jelaskan fitur dan keunggulan produk Anda...">{{ old('deskripsi') }}</textarea>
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
                <div class="card border-0 mb-4 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom border-light">
                        <h6 class="mb-0 fw-bold text-dark">Gambar Produk</h6>
                    </div>
                    <div class="card-body p-4 text-center">
                        <label for="image-input" style="cursor: pointer;" class="d-block w-100">
                            <div id="placeholder-icon" class="border border-2 border-dashed rounded p-4 bg-light mb-0 hover-bg-gray transition-all">
                                <i class="fas fa-cloud-upload-alt fa-3x text-secondary mb-3 d-block opacity-50"></i>
                                <p class="text-dark fw-bold mb-1">Klik untuk upload</p>
                                <small class="text-muted">JPG, PNG (Max 2MB)</small>
                            </div>
                            <img id="image-preview" src="#" class="img-fluid rounded shadow-sm w-100 mt-3" style="display: none; object-fit: cover; max-height: 250px;">
                        </label>
                        <input type="file" id="image-input" class="d-none @error('gambar') is-invalid @enderror" 
                            name="gambar" accept="image/*" onchange="previewImage()">
                        @error('gambar')
                            <div class="text-danger small mt-2">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                {{-- Actions --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <button type="submit" class="btn btn-primary w-100 mb-2 py-2 fw-bold shadow-sm">
                            <i class="fas fa-save me-2"></i> Simpan Produk
                        </button>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light w-100 py-2 border text-secondary fw-medium">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        function previewImage() {
            const image = document.querySelector('#image-input');
            const imgPreview = document.querySelector('#image-preview');
            const placeholder = document.querySelector('#placeholder-icon');

            if (image.files && image.files[0]) {
                const oFReader = new FileReader();
                oFReader.readAsDataURL(image.files[0]);

                oFReader.onload = function(oFREvent) {
                    imgPreview.src = oFREvent.target.result;
                    imgPreview.style.display = 'block';
                    placeholder.style.display = 'none';
                }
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