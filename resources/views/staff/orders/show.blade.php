@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 orders-show">
        <div>
            <h3 class="fw-bold mb-1">Order #{{ $order->id }}</h3>
            <span class="text-muted">
                Created on {{ $order->created_at->format('d M Y, h:i A') }}
            </span>
        </div>

        <a href="{{ route('staff.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <div class="row g-4">

        {{-- Order Info --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="fw-semibold mb-3">Order Information</h6>

                    <div class="mb-2">
                        <small class="text-muted">Created By</small>
                        <div class="fw-semibold">
                            {{ $order->user->name ?? 'System' }}
                        </div>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">Status</small>
                        <div>
                            <span class="badge 
                                @if($order->status === 'completed') bg-success
                                @elseif($order->status === 'cancelled') bg-danger
                                @else bg-warning text-dark
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">Total Amount</small>
                        <div class="fw-bold fs-5">
                            ₹ {{ number_format($order->total_amount, 2) }}
                        </div>
                    </div>                    
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white fw-semibold">
                    Order Items
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="d-none d-md-table-cell">#</th>
                                <th>Product</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td class="d-none d-md-table-cell">{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('staff.products.show', $item->product->id) }}">
                                            <strong>{{ $item->product->name }}</strong>
                                        </a>
                                        <div class="text-muted small d-none d-md-table-cell">
                                            SKU: {{ $item->product->sku }}
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        ₹ {{ number_format($item->price) }}
                                    </td>
                                    <td class="text-center">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="text-end fw-semibold">
                                        ₹ {{ number_format($item->price * $item->quantity) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr class="table-light">
                                <th colspan="5" class="text-end fs-6">
                                    Grand Total &nbsp;&nbsp;&nbsp;&nbsp;
                                    ₹ {{ number_format($order->total_amount, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

        <a href="{{ route('staff.orders.index') }}" class="btn btn-outline-secondary mt-4 orders-back-button">
            <i class="bi bi-arrow-left"></i> Back
        </a>
</div>
@endsection
