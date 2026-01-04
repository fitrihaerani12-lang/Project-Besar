@extends('layouts.admin')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">Ringkasan Dashboard</h3>
            <p class="text-secondary">Ringkasan aktivitas toko dan statistik utama hari ini.</p>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-4 mb-4">
        {{-- Total Revenue --}}
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <span class="d-block text-secondary small text-uppercase fw-bold">Total Pendapatan</span>
                        </div>
                        <div class="icon-shape bg-success bg-opacity-10 text-success rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-dollar-sign fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1 col-truncate">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                    <div class="small text-success fw-medium">
                        <i class="fas fa-arrow-up me-1"></i> Akumulasi total
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Orders --}}
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <span class="d-block text-secondary small text-uppercase fw-bold">Total Pesanan</span>
                        </div>
                        <div class="icon-shape bg-primary-custom bg-opacity-10 text-primary-custom rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-shopping-bag fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stats['total_orders'] }}</h3>
                    <div class="small text-secondary">
                        <span class="text-success fw-bold">{{ $stats['completed_orders'] }}</span> selesai
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Products --}}
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <span class="d-block text-secondary small text-uppercase fw-bold">Produk Aktif</span>
                        </div>
                        <div class="icon-shape bg-info bg-opacity-10 text-info rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-box fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stats['active_products'] }}</h3>
                    <div class="small text-secondary">
                        Dari total <span class="fw-bold">{{ $stats['total_products'] }}</span> produk
                    </div>
                </div>
            </div>
        </div>

        {{-- Stock Alerts --}}
        <div class="col-xl-3 col-md-6">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <span class="d-block text-secondary small text-uppercase fw-bold">Stok Kritis</span>
                        </div>
                        <div class="icon-shape bg-danger bg-opacity-10 text-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="fas fa-exclamation-triangle fs-5"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stats['low_stock'] }}</h3>
                    <div class="small text-danger fw-bold">
                        <span class="fw-bold">{{ $stats['out_of_stock'] }}</span> stok habis
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Order Status Quick View --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-secondary text-uppercase small fw-bold mb-2">Pesanan Menunggu</h6>
                        <h4 class="mb-0 text-dark fw-bold">{{ $stats['pending_orders'] }}</h4>
                    </div>
                    <div class="bg-warning bg-opacity-25 rounded-circle p-3 text-warning">
                        <i class="fas fa-clock fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-secondary text-uppercase small fw-bold mb-2">Sedang Diproses</h6>
                        <h4 class="mb-0 text-dark fw-bold">{{ $stats['processing_orders'] }}</h4>
                    </div>
                    <div class="bg-info bg-opacity-25 rounded-circle p-3 text-info">
                        <i class="fas fa-shipping-fast fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 bg-white shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="text-secondary text-uppercase small fw-bold mb-2">Selesai</h6>
                        <h4 class="mb-0 text-dark fw-bold">{{ $stats['completed_orders'] }}</h4>
                    </div>
                    <div class="bg-success bg-opacity-25 rounded-circle p-3 text-success">
                        <i class="fas fa-check-circle fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Recent Orders --}}
        <div class="col-lg-8">
            <div class="card border-0 h-100 shadow-sm">
                <div class="card-header bg-white border-bottom border-light py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-dark">Pesanan Terbaru</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-light text-primary-custom fw-bold rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase border-0 fw-bold">ID</th>
                                    <th class="py-3 small text-uppercase border-0 fw-bold">Pelanggan</th>
                                    <th class="py-3 small text-uppercase border-0 fw-bold">Total</th>
                                    <th class="py-3 small text-uppercase border-0 fw-bold">Status</th>
                                    <th class="pe-4 py-3 small text-uppercase border-0 fw-bold text-end">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_orders as $order)
                                    <tr>
                                        <td class="ps-4 fw-medium">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-decoration-none fw-bold text-dark">
                                                #{{ $order->id }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="fw-medium text-dark">{{ $order->user->name }}</span>
                                        </td>
                                        <td class="fw-bold text-dark">
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            @if($order->status == 'pending')
                                                <span class="badge bg-warning text-dark bg-opacity-25 border border-warning rounded-pill px-3 py-2">Menunggu</span>
                                            @elseif($order->status == 'processing')
                                                <span class="badge bg-info text-info bg-opacity-10 border border-info rounded-pill px-3 py-2">Diproses</span>
                                            @elseif($order->status == 'shipped')
                                                <span class="badge bg-primary text-primary bg-opacity-10 border border-primary rounded-pill px-3 py-2">Dikirim</span>
                                            @elseif($order->status == 'completed')
                                                <span class="badge bg-success text-success bg-opacity-10 border border-success rounded-pill px-3 py-2">Selesai</span>
                                            @else
                                                <span class="badge bg-danger text-danger bg-opacity-10 border border-danger rounded-pill px-3 py-2">Batal</span>
                                            @endif
                                        </td>
                                        <td class="pe-4 text-end text-secondary small fw-medium">
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="fas fa-box-open fs-1 mb-3 opacity-25"></i>
                                            <p class="mb-0 small fw-medium">Belum ada pesanan terbaru.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Low Stock & Top Products Combined --}}
        <div class="col-lg-4">
            {{-- Low Stock --}}
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white border-bottom border-light py-3">
                    <h5 class="fw-bold mb-0 text-dark">Stok Menipis</h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse($low_stock_products as $product)
                            <li class="list-group-item border-0 d-flex align-items-center px-4 py-3 border-bottom border-light last:border-0">
                                <div class="position-relative">
                                    @if($product->gambar)
                                        <img src="{{ asset('storage/products/' . $product->gambar) }}" class="rounded" width="50" height="50" style="object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-secondary" style="width: 50px; height: 50px;">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                    @if($product->stok == 0)
                                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                                    @endif
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 150px;">{{ $product->nama }}</h6>
                                    <small class="text-muted d-block">{{ $product->category->nama ?? 'Tanpa Kategori' }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="badge {{ $product->stok == 0 ? 'bg-danger' : 'bg-warning text-dark' }} rounded-pill px-3">
                                        {{ $product->stok }} unit
                                    </span>
                                </div>
                            </li>
                        @empty
                            <li class="list-group-item border-0 text-center py-4 text-muted small">
                                <i class="fas fa-check-circle text-success mb-2 fs-4"></i><br>
                                Stok aman.
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Top Selling (Mini) --}}
            @if($top_products->count() > 0)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom border-light py-3">
                        <h5 class="fw-bold mb-0 text-dark">Terlaris</h5>
                    </div>
                    <div class="card-body p-0">
                         <ul class="list-group list-group-flush">
                            @foreach($top_products->take(3) as $product)
                                <li class="list-group-item border-0 d-flex align-items-center px-4 py-3 border-bottom border-light last:border-0">
                                    <div class="fw-bold text-secondary me-3">#{{ $loop->iteration }}</div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-bold text-dark text-truncate" style="max-width: 180px;">{{ $product->nama }}</h6>
                                        <small class="text-muted fw-medium">{{ $product->sold_count }} terjual</small>
                                    </div>
                                </li>
                            @endforeach
                         </ul>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection