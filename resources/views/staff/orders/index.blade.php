@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Orders</h2>

        <a href="{{ route('staff.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> New Order
        </a>
    </div>

    {{-- Orders Table --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Index</th>
                        <th>Order ID</th>
                        <th class="d-none d-md-table-cell">Total</th>
                        <th>Status</th>
                        <th class="d-none d-lg-table-cell">Date</th>
                        <th class="text-center" width="80">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($staff_orders as $order)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $order->id }}</strong>
                        </td>

                        <td class="d-none d-md-table-cell">
                            ₹{{ number_format($order->total_amount, 2) }}
                        </td>

                        {{-- Status --}}
                        <td>
                            <span class="badge rounded-pill
                                @if($order->status === 'completed') bg-success
                                @elseif($order->status === 'cancelled') bg-danger
                                @else bg-warning text-dark
                                @endif
                            ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="d-none d-lg-table-cell">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-3">

                                {{-- View --}}
                                <a href="{{ route('staff.orders.show', $order) }}" class="text-info" title="View Order">
                                    <i class="bi bi-eye fs-5"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            No orders found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
