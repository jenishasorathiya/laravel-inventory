@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-4">
        <h2>Categories</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategory">
            + Add Category
        </button>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Index</th>
                        <th>Name</th>
                        <th class="d-none d-md-table-cell">Slug</th>
                        <th class="d-none d-lg-table-cell">Description</th>
                        <th class="text-center" style="width: 70px;">Status</th>
                        <th class="text-center" style="width: 100px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td> {{ $loop->iteration }} </td>
                        
                        <td>
                            <strong>{{ $category->name }}</strong>
                        </td>

                        <td class="d-none d-md-table-cell">
                            <span class="text-muted">{{ $category->slug }}</span>
                        </td>

                        <td class="d-none d-lg-table-cell">
                            {{ $category->description ?? '—' }}
                        </td>

                        {{-- Status --}}
                        <td class="text-center">
                            <form action="{{ route('categories.toggle', $category) }}" method="POST">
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
                                            {{ $category->is_active ? 'checked' : '' }}
                                        >
                                    </div>

                                    {{-- <small class="{{ $category->is_active ? 'text-success' : 'text-muted' }}">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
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
                                   data-bs-target="#editCategory{{ $category->id }}"
                                   title="Edit Category">
                                    <i class="bi bi-pencil-square fs-5"></i>
                                </a>

                                {{-- Edit Category Modal --}}
                                <div class="modal fade" id="editCategory{{ $category->id }}">
                                    <div class="modal-dialog">
                                        <form method="POST" action="{{ route('categories.update', $category->id) }}" class="modal-content">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5>Update Category</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Category name </label>
                                                    <input class="form-control mb-2" name="name" placeholder="Category name" value="{{ $category->name }}" required>
                                                </div>

                                                <div class="form-content mb-4">
                                                    <label class="mb-2"> Slug </label>
                                                    <input class="form-control mb-2" name="slug" placeholder="Slug" value="{{ $category->slug }}" required>
                                                </div>
                                                
                                                <div class="form-content">
                                                    <label class="mb-2"> Description </label>
                                                    <input name="description" class="form-control mb-2"value="{{ $category->description }}"  placeholder="Description">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button class="btn btn-primary">Save</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                {{-- Delete --}}
                                <form action="{{ route('categories.destroy', $category) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete category?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn p-0 border-0 bg-transparent text-danger"
                                            title="Delete Category">
                                        <i class="bi bi-trash fs-5"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategory">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('categories.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5>Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="form-content mb-4">
                    <label class="mb-2"> Category name </label>
                    <input class="form-control mb-2" name="name" placeholder="Category name" required>
                </div>

                <div class="form-content mb-4">
                    <label class="mb-2"> Slug </label>
                    <input class="form-control mb-2" name="slug" placeholder="Slug" required>
                </div>
                
                <div class="form-content">
                    <label class="mb-2"> Description </label>
                    <input name="description" class="form-control mb-2" placeholder="Description">
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>


@endsection