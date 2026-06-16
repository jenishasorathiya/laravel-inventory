@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3 stock-header">
        <h4 class="mb-0">Category Wise Report</h4>

        <div>
            <a href="{{ route('admin.reports') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back
            </a>

            <a href="{{ route('export.categoryPdf') }}" class="btn btn-danger btn-sm">
                Export PDF
            </a>

            <a href="{{ route('export.categoryExcel') }}" class="btn btn-success btn-sm">
                Export Excel
            </a>
        </div>
    </div>

    <div class="card border-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0 category-table">
                    
                <thead class="table-light">
                    <tr>
                        <th class="d-none d-md-table-cell">#</th>
                        <th>Category Name</th>
                        <th>Total Products</th>
                        <th>Total Stock</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($report as $key => $data)
                        <tr>
                            <td class="d-none d-md-table-cell">{{ $key + 1 }}</td>
                            <td>{{ $data['name'] }}</td>
                            <td>{{ $data['total_products'] }}</td>
                            <td>
                                @if($data['total_stock'] <= 5)
                                    <span class="badge bg-danger">
                                        {{ $data['total_stock'] }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $data['total_stock'] }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                {{ number_format($data['total_sales'] ) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                No category data found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if(count($report) > 0)
                    <tfoot class="table-light">
                        <tr>
                            <th class="d-none d-md-table-cell"></th>
                            <th></th>
                            <th>
                                {{ collect($report)->sum('total_products') }}
                            </th>
                            <th>
                                {{ collect($report)->sum('total_stock') }}
                            </th>
                            <th>
                                ₹ {{ number_format(collect($report)->sum('total_sales')) }}
                            </th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection