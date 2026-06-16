@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">Create Order</h3>
        @error('quantity')
            <div class="text-danger">{{ $message }}</div>
        @enderror
        <a href="{{ route('staff.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    <form method="POST" action="{{ route('staff.orders.store') }}">
        @csrf

        {{-- Order Items --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white fw-semibold">
                Order Items
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0" id="orderTable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th class="text-end d-none d-md-table-cell">Price</th>
                            <th width="120">Qty</th>
                            <th class="text-end">Subtotal</th>
                            <th width="40"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>
                                <select name="products[0][id]" class="form-select product" required>
                                    <option value="">Select product</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                                data-price="{{ $product->price }}">
                                                {{ $product->name }}
                                            </div>
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td class="price text-end d-none d-md-table-cell text-muted">0</td>

                            <td>
                                <input type="number"
                                       name="products[0][qty]"
                                       class="form-control qty"
                                       min="1"
                                       value="1">
                            </td>

                            <td class="subtotal text-end fw-semibold">0</td>

                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-link text-danger remove"
                                        title="Remove">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white">
                <button type="button" class="btn btn-outline-primary" id="addRow">
                    <i class="bi bi-plus-circle"></i> Add Product
                </button>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="row justify-content-end">
            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Amount</span>
                            <strong>₹ <span id="grandTotal">0</span></strong>
                        </div>

                        <button class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-check-circle me-1"></i>
                            Create Order
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection


@push('order-script')
<script>
let index = 1;

document.getElementById('addRow').addEventListener('click', function () {
    const tbody = document.querySelector('#orderTable tbody');
    const firstRow = tbody.querySelector('tr');
    const row = firstRow.cloneNode(true);

    row.querySelectorAll('input, select').forEach(el => el.value = '');
    row.querySelector('.price').innerText = 0;
    row.querySelector('.subtotal').innerText = 0;

    row.querySelector('.product').name = `products[${index}][id]`;
    row.querySelector('.qty').name = `products[${index}][qty]`;
    row.querySelector('.qty').value = 1;

    tbody.appendChild(row);
    updateProductOptions();
    index++;
});

document.addEventListener('change', function (e) {
    if (e.target.classList.contains('product')) {
        const price = e.target.selectedOptions[0]?.dataset.price || 0;
        e.target.closest('tr').querySelector('.price').innerText = price;
        updateProductOptions();
        calculate();
    }
});

document.addEventListener('input', function (e) {
    if (e.target.classList.contains('qty')) {
        calculate();
    }
});

document.addEventListener('click', function (e) {
    if (e.target.closest('.remove')) {
        const row = e.target.closest('tr');
        if (document.querySelectorAll('#orderTable tbody tr').length > 1) {
            row.remove();
            calculate();
        }
    }
});

function calculate() {
    let total = 0;

    document.querySelectorAll('#orderTable tbody tr').forEach(row => {
        const price = parseFloat(row.querySelector('.price').innerText) || 0;
        const qty = parseInt(row.querySelector('.qty').value) || 0;
        const subtotal = price * qty;

        row.querySelector('.subtotal').innerText = subtotal.toFixed(2);
        total += subtotal;
    });

    document.getElementById('grandTotal').innerText = total.toFixed(2);
}

function updateProductOptions() {
    // Get all selected product IDs
    let selected = [];

    document.querySelectorAll('.product').forEach(select => {
        if (select.value) {
            selected.push(select.value);
        }
    });

    // Loop through all selects
    document.querySelectorAll('.product').forEach(select => {

        select.querySelectorAll('option').forEach(option => {

            if (!option.value) return; // skip "Select product"

            // Disable if selected in another dropdown
            if (selected.includes(option.value) && select.value !== option.value) {
                option.disabled = true;
            } else {
                option.disabled = false;
            }

        });
    });
}
</script>
@endpush
