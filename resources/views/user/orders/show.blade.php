@extends('layouts.user')

@section('content')
    <div class="container py-5">
        {{-- Page Header --}}
        <div class="row mb-5">
            <div class="col-md-12">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"
                                class="text-decoration-none text-muted">Beranda</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('user.orders.index') }}"
                                class="text-decoration-none text-muted">Pesanan Saya</a></li>
                        <li class="breadcrumb-item active fw-bold text-dark" aria-current="page">Pesanan #{{ $order->id }}
                        </li>
                    </ol>
                </nav>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold display-6">Pesanan #{{ $order->id }}</h2>
                        <p class="text-muted mb-0">Dibuat pada {{ $order->created_at->format('d F Y \j\a\m H:i') }}</p>
                    </div>
                    <a href="{{ route('user.orders.index') }}"
                        class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Pesanan
                    </a>
                </div>
            </div>
        </div>

        {{-- Order Status Tracker --}}
        <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden">
            <div class="card-body p-5">
                <h5 class="fw-bold mb-5 text-dark">Status Pesanan</h5>
                <div class="order-tracker">
                    <div
                        class="tracker-step {{ in_array($order->status, ['pending', 'processing', 'shipped', 'completed']) ? 'active' : '' }}">
                        <div class="tracker-icon shadow-sm"><i class="fas fa-receipt"></i></div>
                        <div class="tracker-label">Dipesan</div>
                    </div>
                    <div
                        class="tracker-line {{ in_array($order->status, ['processing', 'shipped', 'completed']) ? 'active' : '' }}">
                    </div>

                    <div
                        class="tracker-step {{ in_array($order->status, ['processing', 'shipped', 'completed']) ? 'active' : '' }}">
                        <div class="tracker-icon shadow-sm"><i class="fas fa-box-open"></i></div>
                        <div class="tracker-label">Diproses</div>
                    </div>
                    <div class="tracker-line {{ in_array($order->status, ['shipped', 'completed']) ? 'active' : '' }}">
                    </div>

                    <div class="tracker-step {{ in_array($order->status, ['shipped', 'completed']) ? 'active' : '' }}">
                        <div class="tracker-icon shadow-sm"><i class="fas fa-shipping-fast"></i></div>
                        <div class="tracker-label">Dikirim</div>
                    </div>
                    <div class="tracker-line {{ $order->status == 'completed' ? 'active' : '' }}"></div>

                    <div class="tracker-step {{ $order->status == 'completed' ? 'active' : '' }}">
                        <div class="tracker-icon shadow-sm"><i class="fas fa-check"></i></div>
                        <div class="tracker-label">Terkirim</div>
                    </div>
                </div>

                @if($order->status == 'cancelled')
                    <div class="alert alert-danger mt-5 mb-0 rounded-3 border-0 d-flex align-items-center">
                        <i class="fas fa-times-circle me-3 fs-4"></i>
                        <div>
                            <strong>Pesanan Dibatalkan</strong>
                            <p class="mb-0 small">Pesanan ini telah dibatalkan.</p>
                        </div>
                    </div>
                @endif

                @if($order->tracking_number)
                    <div class="alert alert-light border mt-4 mb-0 rounded-3 d-flex align-items-center bg-light">
                        <i class="fas fa-barcode me-3 fs-4 text-dark opacity-50"></i>
                        <div>
                            <strong class="text-uppercase text-muted small letter-spacing-1">Nomor Resi</strong>
                            <div class="font-monospace fs-5 fw-bold text-dark">{{ $order->tracking_number }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-5">
            {{-- Order Items --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                    <div
                        class="card-header bg-white py-3 px-4 border-bottom text-uppercase fw-bold text-muted small letter-spacing-1">
                        Item Pesanan
                    </div>
                    <div class="card-body p-0">
                        @foreach($order->items as $item)
                            <div class="p-4 border-bottom">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-4">
                                        @if($item->product->gambar)
                                            <img src="{{ asset('storage/products/' . $item->product->gambar) }}"
                                                alt="{{ $item->product->nama }}" class="rounded-3 shadow-sm object-fit-cover"
                                                style="width: 80px; height: 80px;">
                                        @else
                                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center"
                                                style="width: 80px; height: 80px;">
                                                <i class="fas fa-image text-muted opacity-50 fs-4"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 fw-bold text-dark">{{ $item->product->nama }}</h6>
                                        <p class="text-muted mb-2 small">
                                            {{ $item->product->category->nama ?? 'Tanpa Kategori' }}</p>
                                        <div class="text-muted small">
                                            Jml: <span class="fw-bold text-dark me-3">{{ $item->quantity }}</span>
                                            Harga: <span class="fw-bold text-dark">Rp
                                                {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-bold text-dark fs-5">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="bg-light p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 mb-0 fw-bold text-dark">Total Pembayaran</span>
                                <span class="h4 mb-0 fw-bold text-dark">Rp
                                    {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Order Activity --}}
                @if($order->statusHistory->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white py-3 px-4 border-bottom text-uppercase fw-bold text-muted small letter-spacing-1">
                            Aktivitas Pesanan
                        </div>
                        <div class="card-body p-4">
                            <div class="activity-timeline ps-3">
                                @foreach($order->statusHistory as $history)
                                    <div class="activity-item position-relative pb-4">
                                        <div class="activity-dot rounded-circle border border-white shadow-sm
                                                        @if($history->status == 'completed') bg-success
                                                        @elseif($history->status == 'cancelled') bg-danger
                                                        @elseif($history->status == 'shipped') bg-primary
                                                        @elseif($history->status == 'processing') bg-info
                                                        @else bg-warning
                                                        @endif">
                                        </div>
                                        <div class="ps-4">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark text-capitalize">
                                                        @if($history->status == 'pending') Pesanan Dibuat
                                                        @elseif($history->status == 'processing') Pesanan Diproses
                                                        @elseif($history->status == 'shipped') Pesanan Dikirim
                                                        @elseif($history->status == 'completed') Pesanan Selesai
                                                        @elseif($history->status == 'cancelled') Pesanan Dibatalkan
                                                        @else {{ $history->status }}
                                                        @endif
                                                    </h6>
                                                    @if($history->notes)
                                                        <p class="text-muted mb-0 small">{{ $history->notes }}</p>
                                                    @endif
                                                </div>
                                                <small class="text-muted text-nowrap ms-2" style="font-size: 0.75rem;">
                                                    {{ $history->created_at->format('d M, H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Summary & Address --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 sticky-lg-top" style="top: 100px;">
                    <div class="card-header bg-dark text-white py-3 px-4">
                        <h6 class="mb-0 fw-bold text-uppercase letter-spacing-1 small">Ringkasan Pesanan</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4 pb-4 border-bottom">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">ID Pesanan</span>
                                <span class="fw-bold text-dark">#{{ $order->id }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Tanggal</span>
                                <span>{{ $order->created_at->format('d M, Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Status</span>
                                <span>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark rounded-pill">Menunggu</span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge bg-info rounded-pill">Diproses</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-primary rounded-pill">Dikirim</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success rounded-pill">Selesai</span>
                                    @else
                                        <span class="badge bg-danger rounded-pill">Dibatalkan</span>
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Pembayaran</span>
                                <span>
                                    @if($order->payment_status == 'paid')
                                        <span class="badge bg-success rounded-pill">Lunas</span>
                                    @else
                                        <span class="badge bg-secondary rounded-pill">Belum Lunas</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-3 text-dark text-uppercase small letter-spacing-1">Alamat Pengiriman</h6>
                            <div class="bg-light p-3 rounded-3 border">
                                <p class="text-secondary mb-0 small lh-base fw-medium">
                                    <i class="fas fa-map-marker-alt me-2 text-warning"></i>
                                    {{ $order->shipping_address }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($order->payment_status == 'unpaid' && $order->status != 'cancelled')
                    <div
                        class="alert alert-warning border-0 shadow-sm rounded-4 d-flex flex-column align-items-center text-center p-4">
                        <div class="bg-white rounded-circle p-3 mb-3 text-warning shadow-sm">
                            <i class="fas fa-exclamation-triangle fs-3"></i>
                        </div>
                        <h6 class="fw-bold mb-2 text-dark">Menunggu Pembayaran</h6>
                        <p class="text-muted small mb-3">Silakan selesaikan proses pembayaran untuk melanjutkan pesanan Anda.
                        </p>
                        <button class="btn btn-dark w-100 rounded-pill fw-bold" disabled title="Coming Soon">
                            Lanjut ke Pembayaran
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .letter-spacing-1 {
            letter-spacing: 1px;
        }

        /* Tracker */
        .order-tracker {
            display: flex;
            justify-content: space-between;
            position: relative;
        }

        .tracker-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
            position: relative;
            width: 60px;
        }

        .tracker-icon {
            width: 50px;
            height: 50px;
            background: #f8f9fa;
            color: #adb5bd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 10px;
            transition: all 0.3s ease;
            border: 2px solid #fff;
        }

        .tracker-step.active .tracker-icon {
            background: #FACC15;
            color: #111827;
        }

        .tracker-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #adb5bd;
            text-align: center;
        }

        .tracker-step.active .tracker-label {
            color: #111827;
        }

        .tracker-line {
            flex-grow: 1;
            height: 3px;
            background: #e9ecef;
            margin-top: 25px;
            margin-left: -15px;
            margin-right: -15px;
            z-index: 1;
        }

        .tracker-line.active {
            background: #FACC15;
        }

        /* Timeline */
        .activity-timeline {
            border-left: 2px solid #e9ecef;
        }

        .activity-item:last-child {
            padding-bottom: 0 !important;
        }

        .activity-dot {
            width: 14px;
            height: 14px;
            position: absolute;
            left: -8px;
            top: 0;
        }

        @media (max-width: 576px) {
            .order-tracker {
                overflow-x: auto;
                padding-bottom: 20px;
                justify-content: flex-start;
                gap: 20px;
            }

            .tracker-line {
                display: none;
            }
        }
    </style>
@endsection