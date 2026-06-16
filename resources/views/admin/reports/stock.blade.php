@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3 stock-header">
        <h4>Stock Report</h4>

        <div>
            <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>

            <a href="{{ route('export.stockPdf') }}" class="btn btn-danger btn-sm">
                Export PDF
            </a>
            
            <a href="{{ route('export.stockExcel') }}" class="btn btn-success btn-sm">
                Export Excel
            </a>
        </div>
    </div>

    <div class="card border-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th>Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="d-none d-md-table-cell">{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if($product->stock <= 5)
                                    <span class="badge bg-danger">Low</span>
                                @else
                                    <span class="badge bg-success">OK</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection