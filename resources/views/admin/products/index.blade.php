@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h2>Products</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addProduct">
            + Add Product
        </button>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-4 pb-4 pt-4">
        <div class="row g-2 align-items-center">
            <!-- Search -->
            <div class="col-12 col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Search by name" class="form-control">
                </div>
            </div>

            <!-- Category Filter -->
            <div class="col-12 col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-12 col-md-3">
                <select name="is_active" class="form-select">
                    <option value="">All Status</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Inactive</option>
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

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Index</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Category</th>
                        <th class="d-none d-lg-table-cell">Price</th>
                        <th class="d-none d-lg-table-cell">Stock</th>
                        <th class="d-none d-lg-table-cell">Image</th>
                        <th class="text-center" style="width: 70px;">Status</th>
                        <th class="text-center" style="width: 100px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td> {{ $loop->iteration }} </td>
                        
                        <td>
                            <a href="{{ route('admin.products.show', $product->id) }}">
                                <strong>{{ $product->name }}</strong>
                            </a>
                        </td>

                        <td class="d-none d-md-table-cell">
                            <span class="text-muted">{{ $product->category->name }}</span>
                        </td>

                        <td class="d-none d-lg-table-cell">
                            {{ $product->price }}
                        </td>

                        <td class="d-none d-lg-table-cell">
                            {{ $product->stock ?? 0 }}
                        </td>

                        <td class="d-none d-lg-table-cell">
                            @if(isset($product) && $product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="80">
                            @else                            
                            @endif
                        </td>

                        {{-- Status --}}
                        <td class="text-center">
                            <form action="{{ route('admin.products.toggle', $product) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <div class="form-check form-switch m-0">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            role="switch"
                                            name="is_active"
                                            onchange="this.form.submit()"
                                            {{ $product->is_active ? 'checked' : '' }}
                                        >
                                    </div>

                                    {{-- <small class="{{ $product->is_active ? 'text-success' : 'text-muted' }}">
                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                    </small> --}}
                                </div>
                            </form>
                        </td>

                        {{-- Actions --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-3">
                                {{-- Edit --}}
                                <a href="javascript:void(0)"
                                   class="text-primary"
                                   data-bs-toggle="modal"
                                   data-bs-target="#editProduct{{ $product->id }}"
                                   title="Edit Product">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </a>

                                {{-- Edit Product Modal --}}
                                <div class="modal fade" id="editProduct{{ $product->id }}">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="modal-content" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5>Update Product</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Product name </label>
                                                    <input class="form-control mb-2" name="name" placeholder="Product name" value="{{ $product->name }}" required>
                                                </div>

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Sku </label>
                                                    <input class="form-control mb-2" name="sku" placeholder="Product Sku" value="{{ $product->sku }}" required>
                                                </div>

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Category </label>
                                                    <select name="category_id" class="form-control mb-2">
                                                        <option value="">-- Select Category --</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Price </label>
                                                    <input class="form-control mb-2" name="price" placeholder="Price" value="{{ $product->price }}" required>
                                                </div>
                                                
                                                <div class="form-content">
                                                    <label class="mb-2"> Stock </label>
                                                    <input class="form-control mb-2" name="stock" value="{{ $product->stock }}">
                                                </div>

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Image </label>
                                                    <input type="file" name="image" class="form-control mb-2">

                                                    @if(isset($product) && $product->image)
                                                        <div class="mt-2">
                                                            <img src="{{ asset('storage/' . $product->image) }}" width="80">
                                                        </div>
                                                    @endif
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Delete --}}
                                <form action="{{ route('admin.products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete Product?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn p-0 border-0 bg-transparent text-danger"
                                            title="Delete Product">
                                        <i class="bi bi-trash fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No products found.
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
            <strong>{{ $products->firstItem() }}</strong>
            to
            <strong>{{ $products->lastItem() }}</strong>
            of
            <strong>{{ $products->total() }}</strong>
            products
        </div>

        <div>
            {{ $products->links() }}
        </div>
    </div>


</div>

{{-- Add Product Modal --}}
<div class="modal fade" id="addProduct">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.products.store') }}" class="modal-content" enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5>Add Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-content mb-4">
                    <label class="mb-2"> Product name </label>
                    <input class="form-control mb-2" name="name" placeholder="Product name" required>
                </div>

                <div class="form-content mb-4">
                    <label class="mb-2"> Category </label>
                    <select name="category_id" class="form-control mb-2" required>
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-content mb-4">
                    <label class="mb-2"> Price </label>
                    <input type="number" step="0.01" min="0" class="form-control mb-2" name="price" placeholder="Price" required>
                </div>
                
                <div class="form-content">
                    <label class="mb-2"> Stock </label>
                    <input class="form-control mb-2" name="stock" value="0">
                </div>

                <div class="form-content mb-4">
                    <label class="mb-2"> Image </label>
                    <input type="file" name="image" class="form-control mb-2">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

@endsection
