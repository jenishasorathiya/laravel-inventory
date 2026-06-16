@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Orders</h2>

        <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> New Order
        </a>
    </div>

    <div class="card mb-3 shadow-sm pt-2 pb-2">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.orders.index') }}">
                <div class="row g-2 align-items-center">
                    <!-- Customer Filter -->
                    <div class="col-12 col-md-3">
                        <select name="user" class="form-select">
                            <option value="">All Customer</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-12 col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 col-md-2 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel-fill me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Orders Table --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="d-none d-md-table-cell">Index</th>
                        <th>Order ID</th>
                        <th class="d-none d-md-table-cell">Customer</th>
                        <th>Total</th>
                        <th class="d-none d-md-table-cell">Status</th>
                        <th class="d-none d-lg-table-cell">Date</th>
                        <th class="text-center" width="80">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="d-none d-md-table-cell">{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $order->id }}</strong>
                        </td>

                        <td class="d-none d-md-table-cell">
                            {{ $order->user->name }}
                        </td>

                        <td>
                            ₹{{ number_format($order->total_amount, 2) }}
                        </td>

                        {{-- Status --}}
                        <td class="d-none d-md-table-cell">
                            <span class="badge rounded-pill
                                @if($order->status === 'completed') bg-success
                                @elseif($order->status === 'cancelled') bg-danger
                                @else bg-warning text-dark @endif ">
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
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="text-info"
                                   title="View Order">
                                    <i class="bi bi-eye fs-5"></i>
                                </a>

                                {{-- Cancel (Admin Only) --}}
                                @if(auth()->user()->role->slug === 'admin')
                                    <form method="POST"
                                          action="{{ route('admin.orders.destroy', $order) }}"
                                          onsubmit="return confirm('Cancel this order?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn p-0 border-0 bg-transparent text-danger"
                                                title="Cancel Order">
                                            <i class="bi bi-x-circle fs-5"></i>
                                        </button>
                                    </form>
                                @endif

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

    <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
            <div class="text-muted small">
                Showing
                <strong>{{ $orders->firstItem() }}</strong>
                to
                <strong>{{ $orders->lastItem() }}</strong>
                of
                <strong>{{ $orders->total() }}</strong>
                orders
            </div>

            <div>
                {{ $orders->links() }}
            </div>
        </div>

</div>
@endsection
