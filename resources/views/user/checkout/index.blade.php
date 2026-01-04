@extends('layouts.user')

@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-muted">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.cart.index') }}" class="text-decoration-none text-muted">Keranjang</a></li>
                        <li class="breadcrumb-item active fw-bold text-dark" aria-current="page">Checkout</li>
                    </ol>
                </nav>
                <h2 class="fw-bold display-5">Checkout</h2>
                <p class="text-muted">Selesaikan pembelian dan detail pengiriman Anda.</p>
            </div>
        </div>

        <div class="row g-5">
            {{-- Shipping Information --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-truck text-warning me-2"></i>Informasi Pengiriman</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('user.checkout.store') }}" method="POST" id="checkout-form">
                            @csrf
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label for="name" class="form-label fw-bold small text-uppercase text-muted">Nama Lengkap</label>
                                    <input type="text" class="form-control form-control-lg bg-light border-0" id="name" 
                                        value="{{ Auth::user()->name }}" disabled>
                                    <div class="form-text d-flex align-items-center mt-2">
                                        <i class="fas fa-check-circle text-success me-1"></i> Akun Terverifikasi
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <label for="email" class="form-label fw-bold small text-uppercase text-muted">Alamat Email</label>
                                    <input type="email" class="form-control form-control-lg bg-light border-0" id="email" 
                                        value="{{ Auth::user()->email }}" disabled>
                                </div>
                                
                                <div class="col-12">
                                    <label for="shipping_address" class="form-label fw-bold small text-uppercase text-muted">
                                        Alamat Pengiriman <span class="text-danger">*</span>
                                    </label>
                                    <textarea class="form-control form-control-lg bg-white border" id="shipping_address" 
                                        name="shipping_address" rows="5" required
                                        placeholder="Alamat lengkap termasuk jalan, kota, provinsi, dan kode pos..."
                                        style="resize: none;"></textarea>
                                    @error('shipping_address')
                                        <div class="text-danger small mt-1 fw-bold"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                         <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-wallet text-warning me-2"></i>Metode Pembayaran</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-light border d-flex align-items-start rounded-3 mb-0">
                            <i class="fas fa-money-bill-wave fs-4 text-dark me-3 mt-1"></i>
                            <div>
                                <h6 class="alert-heading fw-bold mb-1">Bayar di Tempat (COD) / Transfer Manual</h6>
                                <p class="mb-0 text-muted small">
                                    Pembayaran akan diproses setelah konfirmasi pesanan melalui instruksi WhatsApp atau Email.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-lg-top" style="top: 100px;">
                    <div class="card-header bg-dark text-white py-4 px-4">
                        <h5 class="mb-0 fw-bold">Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4 pe-2" style="max-height: 350px; overflow-y: auto;">
                            @foreach($cartItems as $item)
                                <div class="d-flex align-items-center mb-3 pb-3 border-bottom dashed-border">
                                    <div class="position-relative me-3">
                                        @if($item->product->gambar)
                                            <img src="{{ asset('storage/products/' . $item->product->gambar) }}" 
                                                class="rounded-3 object-fit-cover" width="60" height="60">
                                        @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-image text-muted opacity-50"></i>
                                            </div>
                                        @endif
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark border border-white shadow-sm">
                                            {{ $item->quantity }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-bold text-dark small">{{ Str::limit($item->product->nama, 25) }}</h6>
                                        <small class="text-muted">{{ $item->product->category->nama }}</small>
                                    </div>
                                    <span class="fw-bold text-dark small">Rp {{ number_format($item->product->harga * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2">
                            <div class="d-flex justify-content-between mb-2">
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

                            <button type="submit" form="checkout-form" class="btn btn-warning w-100 py-3 fw-bold shadow-sm rounded-pill transition-all btn-lg-action text-dark mb-3">
                                Buat Pesanan <i class="fas fa-check-circle ms-2"></i>
                            </button>
                            
                            <a href="{{ route('user.cart.index') }}" class="btn btn-link text-muted w-100 text-decoration-none small">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .dashed-border { border-bottom-style: dashed !important; }
        
        .btn-lg-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(250, 204, 21, 0.2) !important;
        }
        
        .transition-all { transition: all 0.3s ease; }
        
        /* Custom Scrollbar for Order Summary */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #ddd; 
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #ccc; 
        }
    </style>
@endsection