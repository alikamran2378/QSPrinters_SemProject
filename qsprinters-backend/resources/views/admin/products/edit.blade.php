@extends('admin.layout')
@section('title', 'Edit Product')
@section('content')
<h3 class="mb-3">Edit Product</h3>
<div class="card shadow-sm"><div class="card-body p-4"><form method="POST" action="{{ route('admin.products.update', $product) }}">@method('PUT') @include('admin.products._form')</form></div></div>
@endsection
