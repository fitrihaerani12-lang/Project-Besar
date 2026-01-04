@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Detail Pesanan #{{ $order->id }}</h3>
            <p class="text-secondary mb-0">Dipesan pada {{ $order->created_at->format('d M Y \p\a\d\a H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="row g-4">
        {{-- Order Items --}}
        <div class="col-lg-8">
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Item Pesanan</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="ps-4 py-3 small text-uppercase border-0 fw-bold">Produk</th>
                                    <th class="py-3 small text-uppercase border-0 fw-bold text-center">Jumlah</th>
                                    <th class="py-3 small text-uppercase border-0 fw-bold text-end">Harga</th>
                                    <th class="pe-4 py-3 small text-uppercase border-0 fw-bold text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center py-2">
                                                @if($item->product->gambar)
                                                    <img src="{{ asset('storage/products/' . $item->product->gambar) }}"
                                                        alt="{{ $item->product->nama }}" class="rounded me-3 shadow-sm border"
                                                        style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center text-secondary"
                                                        style="width: 50px; height: 50px;">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold text-dark">{{ $item->product->nama }}</div>
                                                    <small
                                                        class="text-muted">{{ $item->product->category->nama ?? 'Tanpa Kategori' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">{{ $item->quantity }}</span>
                                        </td>
                                        <td class="text-end text-muted fw-medium">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                        <td class="pe-4 text-end fw-bold text-dark">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-top">
                                <tr>
                                    <td colspan="3" class="text-end py-4 text-secondary small text-uppercase fw-bold">Total
                                        Pesanan</td>
                                    <td class="pe-4 text-end py-4 fw-bold text-primary fs-4">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Order History --}}
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Riwayat Status</h6>
                </div>
                <div class="card-body p-4">
                    @if($order->statusHistory->count() > 0)
                        <div class="timeline">
                            @foreach($order->statusHistory as $history)
                                <div class="timeline-item">
                                    <div class="timeline-marker 
                                                        @if($history->status == 'completed') bg-success border-4 border-white shadow-sm ring-success
                                                        @elseif($history->status == 'cancelled') bg-danger border-4 border-white shadow-sm ring-danger
                                                        @elseif($history->status == 'shipped') bg-primary border-4 border-white shadow-sm ring-primary
                                                        @elseif($history->status == 'processing') bg-info border-4 border-white shadow-sm ring-info
                                                        @else bg-warning border-4 border-white shadow-sm ring-warning
                                                        @endif">
                                    </div>
                                    <div class="timeline-content ms-4">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="mb-0 text-capitalize fw-bold text-dark">{{ $history->status }}</h6>
                                            <small class="text-muted fw-medium"
                                                style="font-size: 0.8rem;">{{ $history->created_at->format('d M H:i') }}</small>
                                        </div>
                                        @if($history->notes)
                                            <p class="text-secondary small mb-0 bg-light p-3 rounded mt-2 border">{{ $history->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                             <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                                <i class="fas fa-history text-muted"></i>
                            </div>
                            <p class="text-muted mb-0 small fw-medium">Belum ada riwayat status.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Update Status Form --}}
            <div class="card border-0 mb-4 bg-primary text-white shadow-sm" style="background-color: var(--primary-color) !important; color: #111827 !important;">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3 border-bottom border-dark pb-2" style="border-color: rgba(0,0,0,0.1) !important;">Update Status</h6>
                    <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Status Pesanan</label>
                            <select name="status" class="form-select border-0 shadow-none bg-white bg-opacity-50 text-dark fw-medium" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses
                                </option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai
                                </option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Status Pembayaran</label>
                            <select name="payment_status" class="form-select border-0 shadow-none bg-white bg-opacity-50 text-dark fw-medium">
                                <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Belum
                                    Dibayar</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Lunas</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Gagal
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Resi (Opsional)</label>
                            <input type="text" name="tracking_number" class="form-control border-0 shadow-none bg-white bg-opacity-50 text-dark placeholder-dark-50"
                                value="{{ $order->tracking_number }}" placeholder="Nomor Resi Pengiriman">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase opacity-75">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control border-0 shadow-none bg-white bg-opacity-50 text-dark placeholder-dark-50" rows="2"
                                placeholder="Info tambahan..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 fw-bold shadow-sm">
                            <i class="fas fa-check-circle me-1"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            {{-- Customer Information --}}
            <div class="card border-0 mb-4 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h6 class="mb-0 fw-bold text-dark">Detail Pelanggan</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar-circle bg-warning bg-opacity-10 text-warning me-3 rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 50px; height: 50px;">
                            <span class="fw-bold fs-4">{{ substr($order->user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <div class="fw-bold text-dark fs-6">{{ $order->user->name }}</div>
                            <div class="small text-muted">{{ $order->user->email }}</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="text-secondary small text-uppercase fw-bold mb-2">Alamat Pengiriman</label>
                        <div class="p-3 bg-light rounded border text-dark">
                            <i class="fas fa-map-marker-alt text-secondary me-2"></i> {{ $order->shipping_address }}
                        </div>
                    </div>

                    @if($order->tracking_number)
                        <div>
                            <label class="text-secondary small text-uppercase fw-bold mb-2">Nomor Resi</label>
                            <div class="p-3 bg-light rounded font-monospace border d-flex justify-content-between align-items-center">
                                <span>{{ $order->tracking_number }}</span>
                                <i class="fas fa-shipping-fast text-secondary"></i>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .timeline {
            position: relative;
            padding-left: 10px;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 30px;
            padding-left: 20px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 6px;
            bottom: -6px;
            width: 2px;
            background: #e5e7eb;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-marker {
            position: absolute;
            left: 0;
            top: 2px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-content {
            position: relative;
            top: -2px;
        }
    </style>
@endsection