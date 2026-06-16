@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3 stock-header">
        <h4>Sales Report</h4>

        <div>
            <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>
            
            <a href="{{ route('export.salesPdf') }}" class="btn btn-danger btn-sm">
                Export PDF
            </a>

            <a href="{{ route('export.salesExcel') }}" class="btn btn-success btn-sm">
                Export Excel
            </a>
        </div>
    </div>

    {{-- Date Filter --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row">
                    <div class="col-md-4 date-format">
                        <label>From Date</label>
                        <input type="date" name="form" class="form-control"
                               value="{{ request('form') }}">
                    </div>

                    <div class="col-md-4 date-format">
                        <label>To Date</label>
                        <input type="date" name="to" class="form-control"
                               value="{{ request('to') }}">
                    </div>

                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>
                        <a href="{{ url()->current() }}" class="btn btn-secondary ms-2">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Sales Table --}}
    <div class="card border-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Order ID</th>
                        <th class="d-none d-md-table-cell">Customer</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th class="d-none d-lg-table-cell">Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>#{{ $order->id }}</td>
                            <td class="d-none d-md-table-cell">{{ $order->user->name ?? '-' }}</td>
                            <td>₹ {{ number_format($order->total_amount) }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td class="d-none d-lg-table-cell">
                                <span class="badge bg-success">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                No sales found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($orders->count() > 0)
                <tfoot>
                    <tr>
                        <th colspan="6" class="text-end">
                           Total Sales: ₹ {{ number_format($sumTotal) }}
                        </th>
                    </tr>
                </tfoot>
                @endif

            </table>
        </div>
    </div>

</div>
@endsection