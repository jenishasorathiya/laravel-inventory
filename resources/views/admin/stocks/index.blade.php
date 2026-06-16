@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Stocks</h2>

        @error('quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror

        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editStock">
            Edit Stock
        </button>
    </div>

    <div class="card mb-3 shadow-sm pt-2 pb-2">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.stocks.index') }}">
                <div class="row g-2 align-items-center">
                    <!-- Type Filter -->
                    <div class="col-12 col-md-3">
                        <select name="type" class="form-select">
                            <option value="">All Type</option>
                            @foreach($types as $type)
                                <option value="{{ $type }}" 
                                    {{ request('type') == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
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

    {{-- Stocks Table --}}
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Date</th>
                        <th class="d-none d-md-table-cell">Type</th>
                        <th>Change</th>
                    </tr>
                </thead>

                <tbody>
                    @if($products->isEmpty())
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No stock history found
                            </td>
                        </tr>
                    @else
                        @foreach($logs as $log)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $log->product->name }}</td>

                                <td class="d-none d-md-table-cell">
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </td>

                                <td class="d-none d-md-table-cell">
                                    {{ ucfirst($log->type) }}
                                </td>

                                <td>
                                    {{ $log->before_change }} → {{ $log->after_change }}
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-2">
        <div class="text-muted small">
            Showing
            <strong>{{ $logs->firstItem() }}</strong>
            to
            <strong>{{ $logs->lastItem() }}</strong>
            of
            <strong>{{ $logs->total() }}</strong>
            stocks
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection


<div class="modal fade" id="editStock">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.products.stock') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5>Edit Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">            
                    <div class="mb-3">
                        <label class="mb-2">Product</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">Select product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
            
                    <div class="mb-3">
                        <label class="mb-2">Quantity</label>
                        <input type="number" name="quantity" class="form-control" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2">Action</label>
                        <select name="action" class="form-select" required>
                            <option value="increase">Increase</option>
                            <option value="decrease">Decrease</option>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Update Stock</button>
            </div>
        </form>
    </div>
</div>