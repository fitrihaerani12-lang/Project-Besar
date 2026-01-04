@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Manajemen Pesanan</h3>
            <p class="text-secondary mb-0">Kelola dan lacak semua pesanan masuk pelanggan.</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 mb-4 shadow-sm">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.orders.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-secondary">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                placeholder="Cari ID Pesanan, Pelanggan..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select text-secondary">
                            <option value="">Semua Status Pesanan</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses
                            </option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="payment_status" class="form-select text-secondary">
                            <option value="">Semua Status Pembayaran</option>
                            <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>Belum Dibayar
                            </option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Lunas</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Gagal
                            </option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100 fw-bold">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary">
                        <tr>
                            <th class="ps-4 py-3 small text-uppercase border-0 fw-bold">ID Pesanan</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold">Pelanggan</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold">Total</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-center">Status</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-center">Pembayaran</th>
                            <th class="py-3 small text-uppercase border-0 fw-bold text-end">Tanggal</th>
                            <th class="pe-4 py-3 small text-uppercase border-0 fw-bold text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark">#{{ $order->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center py-2">
                                        <div class="avatar-circle bg-warning bg-opacity-10 text-warning me-3 rounded-circle d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <span class="fw-bold">{{ substr($order->user->name, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $order->user->name }}</div>
                                            <div class="small text-muted">{{ $order->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-dark">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    <div class="small text-muted fw-normal">{{ $order->items->count() }} item</div>
                                </td>
                                <td class="text-center">
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Menunggu</span>
                                    @elseif($order->status == 'processing')
                                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">Diproses</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">Dikirim</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Selesai</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Dibatalkan</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($order->payment_status == 'paid')
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Lunas</span>
                                    @elseif($order->payment_status == 'failed')
                                        <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Gagal</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">Belum
                                            Dibayar</span>
                                    @endif
                                </td>
                                <td class="text-end text-secondary small fw-medium">
                                    {{ $order->created_at->format('d M Y') }}<br>
                                    <span class="text-muted">{{ $order->created_at->format('H:i') }}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light text-primary border hover-shadow fw-medium"
                                        title="Lihat Detail">
                                        Detail <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted opacity-50 mb-2">
                                        <i class="fas fa-shopping-bag fa-3x"></i>
                                    </div>
                                    <p class="text-secondary mb-0 fw-medium">Tidak ada pesanan ditemukan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
            <div class="card-footer bg-white border-top-0 py-3">
                <div class="d-flex justify-content-center">
                    {{ $orders->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
@endsection