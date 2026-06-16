@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">{{ $product->name }}</h3>
            <span class="text-muted">
                SKU: {{ $product->sku }}
            </span>
        </div>

        <a href="{{ route('staff.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-4">

        {{-- Product Image --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             class="img-fluid rounded mb-3"
                             style="max-height: 300px; object-fit: contain;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                             style="height: 250px;">
                            <span class="text-muted">No Image Available</span>
                        </div>
                    @endif

                    <div class="mt-3">
                        @if($product->is_active)
                            <span class="badge bg-success px-3 py-2">Active</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">Inactive</span>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- Product Details --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">

                    <h6 class="fw-semibold mb-3">Product Information</h6>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Product Name</small>
                            <div class="fw-semibold fs-6">
                                {{ $product->name }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Category</small>
                            <div class="fw-semibold">
                                {{ $product->category->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Price</small>
                            <div class="fw-bold fs-5">
                                ₹ {{ number_format($product->price, 2) }}
                            </div>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted">Stock</small>
                            <div>
                                <span class="fw-semibold 
                                    @if($product->stock <= 5) text-danger @endif">
                                    {{ $product->stock }} Units
                                </span>

                                @if($product->stock <= 5)
                                    <span class="badge bg-danger ms-2">
                                        Low Stock
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Stock Progress Bar --}}
                    <div class="mb-4">
                        <small class="text-muted">Stock Level</small>
                        @php
                            $percentage = min(100, ($product->stock / 100) * 100);
                        @endphp
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar 
                                @if($product->stock <= 5) bg-danger
                                @elseif($product->stock <= 20) bg-warning
                                @else bg-success
                                @endif"
                                role="progressbar"
                                style="width: {{ $percentage }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Previous / Next Navigation --}}
    <div class="d-flex justify-content-between mt-4">
        <div>
            @if($previous)
                <a href="{{ route('staff.products.show', $previous->id) }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Previous
                </a>
            @endif
        </div>

        <div>
            @if($next)
                <a href="{{ route('staff.products.show', $next->id) }}"
                   class="btn btn-outline-secondary">
                    Next <i class="bi bi-arrow-right"></i>
                </a>
            @endif
        </div>
    </div>

</div>
@endsection
