@extends('layouts.admin')

@section('title', 'Products')

@section('content')

<div class="page-header">
    <h1 class="page-title">Products</h1>
    <div class="d-flex gap-2">
        {{-- Form untuk delete multiple — menggunakan POST --}}
        <form id="delete-multiple-form" method="POST" action="{{ route('admin.products.destroy_multiple') }}">
            @csrf
            {{-- TIDAK PERLU @method('DELETE') karena route sekarang POST --}}
            <button type="submit" id="delete-selected-btn" class="btn btn-outline-secondary" disabled>
                <i class="fas fa-trash me-1"></i> <span>Delete Selected</span>
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
            <i class="fas fa-plus me-1"></i> Add Product
        </a>
    </div>
</div>

<div class="card-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">
                        <input type="checkbox" id="select-all" class="form-check-input">
                    </th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        {{-- Wajib: name="product_ids[]" dan value="{{ $product->id }}" --}}
                        <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="row-checkbox form-check-input">
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="flex-shrink-0">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" class="img-thumbnail-custom" alt="{{ $product->name }}">
                                @else
                                    <div class="img-thumbnail-custom bg-light d-flex align-items-center justify-content-center text-muted small border">
                                        No Img
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="fw-bold text-dark d-block">{{ $product->name }}</span>
                            </div>
                        </div>
                    </td>

                    <td>{{ $product->category ?? '-' }}</td>

                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>

                    <td>{{ $product->variants->sum('stock') }}</td>

                    <td>
                        @php
                            $badgeClass = 'bg-draft';
                            $text = 'Draft';

                            if ($product->status == 'Active') {
                                $badgeClass = 'bg-active';
                                $text = 'Active';
                            } elseif ($product->status == 'Scheduled') {
                                $badgeClass = 'bg-scheduled';
                                $text = 'Scheduled';
                            }
                        @endphp
                        <span class="badge-custom {{ $badgeClass }}">
                            {{ $text }}
                        </span>
                    </td>

                    <td class="text-end">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="text-decoration-none fw-bold" style="color: var(--primary);">
                            Details
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        No products found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $products->links() }}
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');
    const deleteBtn = document.getElementById('delete-selected-btn');
    const form = document.getElementById('delete-multiple-form');

    function updateDeleteButton() {
        const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
        deleteBtn.disabled = checkedCount === 0;
        deleteBtn.querySelector('span').textContent =
            checkedCount > 0 ? `Delete (${checkedCount})` : 'Delete Selected';
    }

    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateDeleteButton);
    });

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            rowCheckboxes.forEach(cb => cb.checked = selectAll.checked);
            updateDeleteButton();
        });
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
            if (checkedCount === 0) {
                e.preventDefault();
                alert('Please select at least one product to delete.');
                return;
            }

            if (!confirm('Are you sure you want to delete the selected products? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    }

    updateDeleteButton(); // Initialize button state
});
</script>
@endpush