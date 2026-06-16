@extends('layouts.main')

@section('content')
<div class="container-fluid staff-dashboard">

    {{-- Header --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Staff Dashboard</h2>
    </div>

    {{-- Stats --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6">
            <div class="stat-card blue">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="stat-info">
                    <span>Total Products</span>
                    <h3>{{ $productCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="stat-card green">
                <div class="stat-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div class="stat-info">
                    <span>My Orders</span>
                    <h3>{{ $myOrders }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock --}}
    <div class="card shadow-sm border-0">
        <div class="card-header low-stock-header">
            <i class="bi bi-exclamation-circle me-2"></i>
            Low Stock Products
        </div>

        <div class="card-body text-center py-5">
            @if($lowStockProducts->count())
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Index</th>
                            <th>Product</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockProducts as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $product->name }}</td>
                                <td class="text-danger fw-bold">
                                    {{ $product->stock }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    <h5 class="mt-3">All stocks are healthy</h5>
                    <p class="text-muted mb-0">
                        No products are running low right now.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>


@endsection