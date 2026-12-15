@extends('admin.layout')
@section('title', $order->reference)
@section('content')
@php
  $dims = collect([$order->length, $order->width, $order->height])->filter(fn ($v) => $v !== null);
  $size = $dims->isNotEmpty() ? $dims->map(fn ($v) => rtrim(rtrim($v, '0'), '.'))->implode(' x ') . ' ' . $order->unit : '-';
@endphp

<a href="{{ route('admin.orders.index') }}" class="text-decoration-none">&larr; All orders</a>
<h3 class="mt-2 mb-4">{{ $order->reference }} <small class="text-muted fs-6">{{ $order->created_at->format('d M Y, h:i A') }}</small></h3>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm mb-4"><div class="card-body">
      <h5><i class="bi bi-person-circle me-2 text-info"></i>Customer</h5>
      <dl class="row mb-0">
        <dt class="col-sm-4">Name</dt><dd class="col-sm-8">{{ $order->full_name }}</dd>
        <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></dd>
        <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><a href="tel:{{ $order->phone }}">{{ $order->phone }}</a></dd>
        <dt class="col-sm-4">Company</dt><dd class="col-sm-8">{{ $order->company ?: '-' }}</dd>
        <dt class="col-sm-4">City / Address</dt><dd class="col-sm-8">{{ $order->city ?: '-' }} / {{ $order->address ?: '-' }}</dd>
      </dl>
    </div></div>

    <div class="card shadow-sm mb-4"><div class="card-body">
      <h5><i class="bi bi-receipt me-2 text-info"></i>Order details</h5>
      <dl class="row mb-0">
        <dt class="col-sm-4">Category</dt><dd class="col-sm-8">{{ $order->category }}</dd>
        <dt class="col-sm-4">Product</dt><dd class="col-sm-8">{{ $order->product_name }}</dd>
        <dt class="col-sm-4">Quantity</dt><dd class="col-sm-8">{{ number_format($order->quantity) }}</dd>
        <dt class="col-sm-4">Required date</dt><dd class="col-sm-8">{{ $order->required_date->format('d M Y') }}</dd>
        <dt class="col-sm-4">Size</dt><dd class="col-sm-8">{{ $size }}</dd>
        <dt class="col-sm-4">Material</dt><dd class="col-sm-8">{{ $order->material ?: '-' }}{{ $order->thickness ? ', ' . $order->thickness : '' }}</dd>
        <dt class="col-sm-4">Printing</dt><dd class="col-sm-8">{{ $order->printing }}{{ $order->printing !== 'No Printing' && $order->sides ? ' - ' . $order->sides : '' }}</dd>
        <dt class="col-sm-4">Finishing</dt><dd class="col-sm-8">{{ $order->finishing ? implode(', ', $order->finishing) : '-' }}</dd>
        <dt class="col-sm-4">Design</dt>
        <dd class="col-sm-8">
          @if ($order->design_file_path)
            <a href="{{ route('admin.orders.design', $order) }}"><i class="bi bi-download"></i> {{ $order->design_file_name }}</a>
          @elseif ($order->has_design)
            Customer has a design but did not upload a file
          @else
            Customer needs design assistance
          @endif
        </dd>
        <dt class="col-sm-4">Notes</dt><dd class="col-sm-8">{!! nl2br(e($order->notes ?: '-')) !!}</dd>
        <dt class="col-sm-4">Delivery</dt>
        <dd class="col-sm-8">
          {{ $order->delivery_method }}
          @if ($order->delivery_method === 'Delivery')
            <div class="small text-muted">{{ $order->delivery_city }} | {{ $order->delivery_phone }}<br>{!! nl2br(e($order->delivery_notes)) !!}</div>
          @endif
        </dd>
      </dl>
    </div></div>
  </div>

  <div class="col-lg-4">
    <div class="card shadow-sm"><div class="card-body">
      <h5><i class="bi bi-sliders me-2 text-info"></i>Manage order</h5>
      <form method="POST" action="{{ route('admin.orders.update', $order) }}">
        @csrf @method('PATCH')
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            @foreach (\App\Models\CustomOrder::STATUSES as $key => $label)
              <option value="{{ $key }}" @selected(old('status', $order->status) === $key)>{{ $label }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Quoted price (PKR)</label>
          <input type="number" step="0.01" min="0" name="quoted_price" value="{{ old('quoted_price', $order->quoted_price) }}" class="form-control @error('quoted_price') is-invalid @enderror">
          @error('quoted_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
          <label class="form-label">Internal notes</label>
          <textarea name="admin_notes" rows="4" class="form-control">{{ old('admin_notes', $order->admin_notes) }}</textarea>
        </div>
        <button class="btn btn-primary w-100">Save changes</button>
      </form>
    </div></div>
  </div>
</div>
@endsection
