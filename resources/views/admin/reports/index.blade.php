@extends('layouts.main')

@section('content')
<div class="container-fluid admin-dashboard">

    <div class="mb-4">
        <h2 class="mb-0">Reports Dashboard</h2>
        <small class="text-muted">Manage and view all system reports</small>
    </div>

    <div class="row">

        {{-- Stock Report --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">

                    <div class="mb-3">
                        <i class="bi bi-box-seam fs-1 text-primary"></i>
                    </div>

                    <h5 class="card-title mb-2">Stock Report</h5>
                    <p class="text-muted mb-4">
                        View product stock levels and inventory status.
                    </p>

                    <a href="{{ route('admin.stock') }}" 
                       class="btn btn-primary btn-sm px-3 py-2">
                        View Report
                    </a>

                </div>
            </div>
        </div>


        {{-- Sales Report --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">

                    <div class="mb-3">
                        <i class="bi bi-cash-stack fs-1 text-success"></i>
                    </div>

                    <h5 class="card-title mb-2">Sales Report</h5>
                    <p class="text-muted mb-4">
                        View completed orders and total sales revenue.
                    </p>

                    <a href="{{ route('admin.sales') }}" 
                       class="btn btn-success btn-sm px-3 py-2">
                        View Report
                    </a>

                </div>
            </div>
        </div>


        {{-- Category Report --}}
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">

                    <div class="mb-3">
                        <i class="bi bi-tags fs-1 text-danger"></i>
                    </div>

                    <h5 class="card-title mb-2">Category Report</h5>
                    <p class="text-muted mb-4">
                        View category wise product and sales statistics.
                    </p>

                    <a href="{{ route('admin.category') }}" 
                       class="btn btn btn-danger btn-sm px-3 py-2">
                        View Report
                    </a>

                </div>
            </div>
        </div>

    </div>

</div>
@endsection
