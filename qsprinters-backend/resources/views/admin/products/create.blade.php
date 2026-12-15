@extends('admin.layout')
@section('title', 'Add Product')
@section('content')
<h3 class="mb-3">Add Product</h3>
<div class="card shadow-sm"><div class="card-body p-4"><form method="POST" action="{{ route('admin.products.store') }}">@include('admin.products._form')</form></div></div>
@endsection
