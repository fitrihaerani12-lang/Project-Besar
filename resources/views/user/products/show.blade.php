@extends('layouts.user')

@section('content')
    <div class="container py-5">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item active text-dark" aria-current="page">Detail Produk</li>
            </ol>
        </nav>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="row g-0">
                    {{-- Product Image --}}
                    <div class="col-md-5 bg-light">
                        <div class="position-relative h-100" style="min-height: 400px;">
                            @if($product->gambar)
                                <img src="{{ asset('storage/products/' . $product->gambar) }}" 
                                    class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" 
                                    alt="{{ $product->nama }}">
                            @else
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-secondary">
                                    <i class="fas fa-camera fa-4x opacity-25"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Product Details --}}
                    <div class="col-md-7">
                        <div class="p-4 p-md-5 h-100 d-flex flex-column">
                            <div class="mb-auto">
                                <small class="text-warning fw-bold text-uppercase letter-spacing-1 mb-2 d-block">
                                    {{ $product->category->nama ?? 'Tanpa Kategori' }}
                                </small>
                                <h1 class="display-6 fw-bold text-dark mb-3">{{ $product->nama }}</h1>
                                <h2 class="fw-bold text-dark mb-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</h2>

                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark mb-2">Deskripsi</h6>
                                    <p class="text-muted leading-relaxed">
                                        {!! nl2br(e($product->deskripsi)) !!}
                                    </p>
                                </div>

                                <div class="mb-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center gap-2 text-muted small">
                                            <i class="fas fa-box"></i>
                                            @if($product->stok > 0)
                                                <span>Stok: <strong>{{ $product->stok }}</strong></span>
                                            @else
                                                <span class="text-danger fw-bold">Stok Habis</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-4 border-top">
                                @if($product->stok > 0)
                                    <form action="{{ route('user.cart.store') }}" method="POST" class="row g-3">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        
                                        <div class="col-auto">
                                            <div class="input-group">
                                                <button class="btn btn-outline-secondary" type="button" onclick="decrementQuantity()">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" id="quantity" class="form-control text-center border-secondary" 
                                                    value="1" min="1" max="{{ $product->stok }}" style="width: 60px;">
                                                <button class="btn btn-outline-secondary" type="button" onclick="incrementQuantity()">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="col">
                                            <button type="submit" class="btn btn-warning w-100 fw-bold shadow-sm">
                                                <i class="fas fa-shopping-bag me-2"></i> Tambah ke Keranjang
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <button class="btn btn-secondary w-100 fw-bold disabled" disabled>
                                        <i class="fas fa-ban me-2"></i> Stok Habis
                                    </button>
                                @endif
                                <div class="mt-3 text-center">
                                    <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small fw-medium">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Katalog
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function incrementQuantity() {
            var input = document.getElementById('quantity');
            var max = parseInt(input.getAttribute('max'));
            var value = parseInt(input.value);
            if (value < max) {
                input.value = value + 1;
            }
        }

        function decrementQuantity() {
            var input = document.getElementById('quantity');
            var value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
            }
        }
    </script>
    @endpush
@endsection
