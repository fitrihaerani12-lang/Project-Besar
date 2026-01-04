@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        {{-- Page Header --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-1">Product Details</h2>
                        <p class="text-muted mb-0">View complete product information</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-warning text-white">
                            <i class="fas fa-edit me-2"></i> Edit Product
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            {{-- Product Image --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Product Image</h6>
                    </div>
                    <div class="card-body text-center p-4">
                        @if($product->gambar)
                            <img src="{{ asset('storage/products/' . $product->gambar) }}" class="img-fluid rounded shadow-sm"
                                style="max-height: 400px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                style="height: 300px;">
                                <i class="fas fa-image text-muted fs-1"></i>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Quick Stats --}}
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Quick Stats</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <span class="text-muted">Stock Status:</span>
                            @if($product->stok <= 0)
                                <span class="badge bg-danger">Out of Stock</span>
                            @elseif($product->stok <= 5)
                                <span class="badge bg-warning text-dark">Low Stock</span>
                            @else
                                <span class="badge bg-success">In Stock</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <span class="text-muted">Available Units:</span>
                            <span class="fw-bold">{{ $product->stok }}</span>
                        </div>
                        @if(isset($product->sold_count))
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted">Total Sold:</span>
                                <span class="fw-bold text-success">{{ $product->sold_count }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Product Information --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">Product Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <h3 class="fw-bold text-dark mb-2">{{ $product->nama }}</h3>
                            @if(isset($product->status))
                                @if($product->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($product->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            @endif
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">Category</small>
                                    <div class="fw-bold">
                                        @if($product->category)
                                            <i class="fas fa-tag text-primary me-2"></i>
                                            {{ $product->category->nama }}
                                        @else
                                            <span class="text-muted">Uncategorized</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted d-block mb-1">Price</small>
                                    <div class="fw-bold fs-5 text-success">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                            @if(isset($product->sku))
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block mb-1">SKU</small>
                                        <div class="fw-bold font-monospace">{{ $product->sku }}</div>
                                    </div>
                                </div>
                            @endif
                            @if(isset($product->weight) && $product->weight > 0)
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded">
                                        <small class="text-muted d-block mb-1">Weight</small>
                                        <div class="fw-bold">{{ $product->weight }} grams</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Description</h6>
                            <div class="p-3 bg-light rounded border">
                                {!! $product->deskripsi !!}
                            </div>
                        </div>

                        @if(isset($product->tags) && $product->tags)
                            <div class="mb-4">
                                <h6 class="fw-bold mb-3">Tags</h6>
                                <div>
                                    @foreach(explode(',', $product->tags) as $tag)
                                        <span class="badge bg-info me-1">{{ trim($tag) }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="border-top pt-3">
                            <small class="text-muted">
                                Created: {{ $product->created_at->format('M d, Y H:i') }} |
                                Last Updated: {{ $product->updated_at->format('M d, Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection