@extends('admin.layout')
@section('title', 'Products')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div><h3 class="mb-1">Products</h3><p class="text-muted mb-0">Manage the products displayed on the customer website.</p></div>
  <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Add product</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0 text-dark"
       style="--bs-table-color: #212529; --bs-table-hover-color: #212529;">
<thead class="table-light"><tr><th>Name</th><th>Category</th><th>Minimum order</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
<tbody>
@forelse ($products as $product)
<tr>
  <td class="fw-semibold">{{ $product->name }}</td><td>{{ $product->category }}</td><td>{{ $product->moq ?: '-' }}</td>
  <td><span class="badge text-bg-{{ $product->is_active ? 'success' : 'secondary' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span></td>
  <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
    <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td>
</tr>
@empty
<tr><td colspan="5" class="text-center text-muted py-5">No products have been added yet.</td></tr>
@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection
