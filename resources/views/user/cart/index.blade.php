@extends('layouts.user')

@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Beranda</a></li>
                        <li class="breadcrumb-item active fw-bold text-dark" aria-current="page">Keranjang Belanja</li>
                    </ol>
                </nav>
                <h2 class="fw-bold display-5">Keranjang Belanja</h2>
                <p class="text-muted">Periksa item Anda sebelum checkout.</p>
            </div>
        </div>

        @if($cartItems->count() > 0)
            <div class="row g-5">
                {{-- Cart Items --}}
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-bottom py-3 px-4">
                            <h5 class="mb-0 fw-bold">{{ $cartItems->count() }} Item dalam Keranjang</h5>
                        </div>
                        <div class="card-body p-0">
                            @foreach($cartItems as $item)
                                <div class="cart-item p-4 border-bottom position-relative">
                                    <div class="row align-items-center g-3">
                                        {{-- Image --}}
                                        <div class="col-md-2 col-3">
                                            @if($item->product && $item->product->gambar)
                                                <img src="{{ asset('storage/products/' . $item->product->gambar) }}"
                                                    class="img-fluid rounded-3 shadow-sm object-fit-cover aspect-ratio-1"
                                                    alt="{{ $item->product->nama }}">
                                            @else
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center aspect-ratio-1">
                                                    <i class="fas fa-image text-muted opacity-50"></i>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        {{-- Product Info --}}
                                        <div class="col-md-4 col-9">
                                            <h6 class="fw-bold mb-1 text-dark">{{ $item->product->nama ?? 'Item Dihapus' }}</h6>
                                            <small class="text-muted d-block mb-2">{{ $item->product->category->nama ?? 'Tanpa Kategori' }}</small>
                                            <span class="badge bg-light text-dark border rounded-pill px-2">
                                                Stok: {{ $item->product->stok ?? 0 }}
                                            </span>
                                        </div>

                                        {{-- Price --}}
                                        <div class="col-md-2 col-4">
                                            <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem;">Harga</small>
                                            <span class="fw-bold text-dark">Rp {{ number_format($item->product->harga, 0, ',', '.') }}</span>
                                        </div>

                                        {{-- Quantity --}}
                                        <div class="col-md-2 col-4">
                                            <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem;">Jml</small>
                                            <form action="{{ route('user.cart.update', $item->id) }}" method="POST" class="cart-update-form">
                                                @csrf
                                                @method('PUT')
                                                <div class="input-group input-group-sm">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="updateCartQuantity(this, -1)">-</button>
                                                    <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                        min="1" max="{{ $item->product->stok ?? 1 }}"
                                                        class="form-control text-center quantity-input fw-bold bg-white"
                                                        readonly onchange="this.form.submit()">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="updateCartQuantity(this, 1)">+</button>
                                                </div>
                                            </form>
                                        </div>

                                        {{-- Subtotal & Delete --}}
                                        <div class="col-md-2 col-4 text-end">
                                            <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem;">Total</small>
                                            <span class="fw-bold text-dark d-block mb-2">Rp {{ number_format($item->product->harga * $item->quantity, 0, ',', '.') }}</span>
                                            
                                            <form action="{{ route('user.cart.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger text-decoration-none p-0 small hover-opacity"
                                                    onclick="return confirm('Hapus item ini?')">
                                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer bg-white py-4 px-4">
                            <a href="{{ route('dashboard') }}#catalog" class="btn btn-outline-dark rounded-pill fw-bold px-4">
                                <i class="fas fa-arrow-left me-2"></i> Lanjut Belanja
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-lg-top" style="top: 100px;">
                        <div class="card-header bg-dark text-white py-4 px-4">
                            <h5 class="mb-0 fw-bold">Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Pengiriman</span>
                                <span class="text-success fw-bold">Gratis</span>
                            </div>
                            <hr class="my-4">
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold fs-5">Total</span>
                                <span class="fw-bold fs-5 text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('user.checkout.index') }}" class="btn btn-warning w-100 py-3 fw-bold shadow-sm rounded-pill transition-all btn-lg-action text-dark">
                                Lanjut ke Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <div class="mt-4 d-flex align-items-center gap-3 justify-content-center text-muted opacity-75">
                                <i class="fab fa-cc-visa fa-2x"></i>
                                <i class="fab fa-cc-mastercard fa-2x"></i>
                                <i class="fas fa-university fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty Cart State --}}
            <div class="text-center py-5 my-5">
                <div class="mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                        <i class="fas fa-shopping-basket fa-3x text-secondary opacity-50"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-3">Keranjang Anda Kosong</h3>
                <p class="text-muted mb-4">Sepertinya Anda belum menambahkan apapun ke keranjang.</p>
                <a href="{{ route('dashboard') }}#catalog" class="btn btn-dark btn-lg rounded-pill px-5 shadow fw-bold">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    <script>
        function updateCartQuantity(button, change) {
            const form = button.closest('form');
            const input = form.querySelector('.quantity-input');
            let value = parseInt(input.value);
            const max = parseInt(input.getAttribute('max'));

            value = isNaN(value) ? 1 : value + change;
            if (value < 1) value = 1;
            if (value > max) value = max;

            input.value = value;
            form.querySelector('button[onclick*="-1"]').disabled = true; // Prevent double click
            form.querySelector('button[onclick*="1"]').disabled = true;
            
            form.submit();
        }
    </script>

    <style>
        .aspect-ratio-1 { aspect-ratio: 1; object-fit: cover; }
        .cart-item:last-child { border-bottom: none !important; }
        .hover-opacity:hover { opacity: 0.7; }
        
        .btn-lg-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        
        .transition-all { transition: all 0.3s ease; }

        input[type=number]::-webkit-inner-spin-button, 
        input[type=number]::-webkit-outer-spin-button { 
            -webkit-appearance: none; 
            margin: 0; 
        }
    </style>
@endsection