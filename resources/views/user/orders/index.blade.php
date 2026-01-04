@extends('layouts.user')

@section('content')
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"
                                class="text-decoration-none text-muted">Beranda</a>
                        </li>
                        <li class="breadcrumb-item active fw-bold text-dark" aria-current="page">Pesanan Saya</li>
                    </ol>
                </nav>
                <h2 class="fw-bold display-5">Pesanan Saya</h2>
                <p class="text-muted">Lacak dan kelola pembelian terbaru Anda.</p>
            </div>
        </div>

        @if($orders->count() > 0)
            <div class="row g-4">
                @foreach($orders as $order)
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 hover-shadow overflow-hidden">
                            <div class="card-body p-4">
                                <div class="row align-items-center g-3">
                                    <div class="col-lg-3 col-md-4">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-light rounded-circle p-2 me-2">
                                                <i class="fas fa-receipt text-warning"></i>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-dark">Pesanan #{{ $order->id }}</h6>
                                        </div>
                                        <small class="text-muted d-block">
                                            <i class="far fa-calendar-alt me-1"></i> {{ $order->created_at->format('d M Y, H:i') }}
                                        </small>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem;">Total
                                            Pembayaran</small>
                                        <h5 class="fw-bold mb-0 text-dark">Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </h5>
                                    </div>

                                    <div class="col-lg-3 col-md-4">
                                        <small class="text-muted d-block mb-1 text-uppercase"
                                            style="font-size: 0.7rem;">Status</small>
                                        @if($order->status == 'pending')
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                                                <i class="fas fa-clock me-1"></i> Menunggu
                                            </span>
                                        @elseif($order->status == 'processing')
                                            <span class="badge bg-info text-white px-3 py-2 rounded-pill fw-bold">
                                                <i class="fas fa-spinner me-1"></i> Diproses
                                            </span>
                                        @elseif($order->status == 'shipped')
                                            <span class="badge bg-primary text-white px-3 py-2 rounded-pill fw-bold">
                                                <i class="fas fa-shipping-fast me-1"></i> Dikirim
                                            </span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold">
                                                <i class="fas fa-check-circle me-1"></i> Selesai
                                            </span>
                                        @else
                                            <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold">
                                                <i class="fas fa-times-circle me-1"></i> Dibatalkan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="col-lg-3 text-lg-end">
                                        <a href="{{ route('user.orders.show', $order->id) }}"
                                            class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm transition-all btn-view">
                                            Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($orders->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $orders->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            {{-- Empty State --}}
            <div class="text-center py-5 my-5">
                <div class="mb-4">
                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 100px; height: 100px;">
                        <i class="fas fa-box-open fa-3x text-secondary opacity-50"></i>
                    </div>
                </div>
                <h3 class="fw-bold mb-3">Belum Ada Pesanan</h3>
                <p class="text-muted mb-4">Anda belum membuat pesanan apapun. Mulai jelajahi koleksi kami!</p>
                <a href="{{ route('dashboard') }}" class="btn btn-dark btn-lg rounded-pill px-5 shadow fw-bold">
                    Mulai Belanja
                </a>
            </div>
        @endif
    </div>

    <style>
        .hover-shadow {
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .hover-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .btn-view:hover {
            background-color: #212529;
            color: #fff;
            transform: translateY(-2px);
        }

        .transition-all {
            transition: all 0.3s ease;
        }
    </style>
@endsection