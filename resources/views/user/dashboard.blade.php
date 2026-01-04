@extends('layouts.user')

@section('content')

    {{-- Hero Section --}}
    <div class="position-relative py-5 bg-dark text-white mb-5 overflow-hidden rounded-3 mx-3 mx-md-5" style="min-height: 400px; display: flex; align-items: center;">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-50" 
            style="background: url('https://images.unsplash.com/photo-1523381210434-271e8be1f52b?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat; filter: blur(2px);">
        </div>
        {{-- Custom Gradient Overlay --}}
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(90deg, #111827 0%, rgba(17, 24, 39, 0.8) 50%, rgba(17, 24, 39, 0) 100%);">
        </div>
        
        <div class="container position-relative z-1">
            <div class="row align-items-center">
                <div class="col-lg-8 ps-lg-5">
                    <span class="text-warning fw-bold text-uppercase letter-spacing-2 mb-3 d-inline-block bg-white bg-opacity-10 px-3 py-1 rounded-pill small border border-light border-opacity-25">
                        Selamat Datang Kembali, {{ Auth::user()->name }}
                    </span>
                    <h1 class="display-3 fw-bolder mb-3 lh-sm text-white">
                        Temukan Gaya<br>
                        <span class="text-warning">Thrift Asia Otentik</span>
                    </h1>
                    <p class="lead text-light opacity-75 mb-4 col-md-10 fw-light">
                        Koleksi pakaian vintage dan secondhand pilihan dari Jepang dan Korea. Temukan gaya unikmu hari ini dengan kualitas terbaik.
                    </p>
                    <a href="#catalog" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg text-dark btn-hover-scale">
                        Belanja Sekarang <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Product Catalog --}}
    <div class="container pb-5" id="catalog">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 border-bottom border-secondary border-opacity-10 pb-4 gap-3">
            <div>
                <h2 class="fw-bold fs-2 text-dark mb-1">Koleksi Terbaru</h2>
                <p class="text-secondary mb-0">Pilihan terbaik minggu ini.</p>
            </div>
            
            {{-- Filter Button (Optional) --}}
            <button class="btn btn-outline-dark rounded-pill px-4 fw-bold">
                <i class="fas fa-sliders-h me-2"></i> Filter
            </button>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            @forelse($products as $product)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card bg-white">
                        {{-- Image Wrapper --}}
                        <div class="position-relative overflow-hidden bg-light rounded-top" style="padding-top: 125%;">
                            <a href="{{ route('user.products.show', $product->id) }}" class="text-decoration-none">
                                @if($product->gambar)
                                    <img src="{{ asset('storage/products/' . $product->gambar) }}" 
                                        class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover transition-transform" 
                                        alt="{{ $product->nama }}">
                                @else
                                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-secondary bg-light">
                                        <i class="fas fa-camera fa-2x opacity-25"></i>
                                    </div>
                                @endif
                            </a>

                            {{-- Badges --}}
                            <div class="position-absolute top-0 start-0 p-3 w-100 d-flex justify-content-between align-items-start z-2">
                                @if($product->stok <= 5 && $product->stok > 0)
                                    <span class="badge bg-warning text-dark shadow-sm border border-white">Stok Terbatas</span>
                                @elseif($product->stok == 0)
                                    <span class="badge bg-danger shadow-sm border border-white">Habis</span>
                                @else
                                    <span></span> {{-- Spacer --}}
                                @endif
                            </div>

                            {{-- Quick Actions --}}
                            <div class="product-actions position-absolute bottom-0 start-0 w-100 p-3 d-flex gap-2 justify-content-center z-2">
                                <a href="{{ route('user.products.show', $product->id) }}" 
                                    class="btn btn-white rounded-circle shadow-sm d-flex align-items-center justify-content-center action-btn text-dark" 
                                    style="width: 42px; height: 42px;" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($product->stok > 0)
                                    <form action="{{ route('user.cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-dark rounded-circle shadow-sm d-flex align-items-center justify-content-center action-btn text-warning" 
                                            style="width: 42px; height: 42px;" title="Tambah ke Keranjang">
                                            <i class="fas fa-shopping-bag"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            
                            {{-- Gradient Overlay for actions clarity --}}
                            <div class="position-absolute bottom-0 start-0 w-100 h-25 bg-gradient-to-t-dark opacity-50 pe-none"></div>
                        </div>

                        {{-- Card Body --}}
                        <div class="card-body pt-3 pb-4">
                            <small class="text-secondary d-block mb-1 text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.05em;">
                                {{ $product->category->nama ?? 'Tanpa Kategori' }}
                            </small>
                            <h5 class="card-title fw-bold text-dark fs-6 mb-2 lh-base">
                                <a href="{{ route('user.products.show', $product->id) }}" class="text-decoration-none text-dark link-hover stretched-link">
                                    {{ Str::limit($product->nama, 40) }}
                                </a>
                            </h5>
                            <div class="d-flex align-items-center justify-content-between mt-auto">
                                <span class="fw-bold text-dark fs-5">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-search fa-2x text-secondary opacity-50"></i>
                    </div>
                    <h5 class="text-dark fw-bold">Produk tidak ditemukan.</h5>
                    <p class="text-muted small">Cek kembali nanti untuk koleksi terbaru.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

    <style>
        .letter-spacing-2 { letter-spacing: 2px; }
        
        .product-card {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        }

        .product-card .object-fit-cover {
            transition: transform 0.7s ease;
        }
        
        .product-card:hover .object-fit-cover {
            transform: scale(1.1);
        }

        .product-actions {
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-actions {
            transform: translateY(-10px);
            opacity: 1;
        }

        .action-btn {
            transition: all 0.2s;
        }
        
        .action-btn:hover {
            transform: scale(1.1);
        }

        .btn-white {
            background-color: white;
            border-color: white;
        }
        
        .bg-gradient-to-t-dark {
            background: linear-gradient(to top, rgba(0,0,0,0.4), transparent);
        }
        
        .btn-hover-scale:hover {
            transform: scale(1.05);
            transition: transform 0.2s;
        }
    </style>
@endsection