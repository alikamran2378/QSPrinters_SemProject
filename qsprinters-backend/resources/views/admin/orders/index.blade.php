@extends('admin.layout')
@section('title', 'Orders')
@section('content')
@php
  $badge = ['new'=>'primary','reviewing'=>'info','quoted'=>'warning','confirmed'=>'success','completed'=>'secondary','cancelled'=>'danger'];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h3 class="mb-0">Custom Orders</h3>
  <form class="d-flex gap-2" method="GET">
    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="">All statuses</option>
      @foreach (\App\Models\CustomOrder::STATUSES as $key => $label)
        <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }} ({{ $counts[$key] ?? 0 }})</option>
      @endforeach
    </select>
    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search name, phone, ref...">
    <button class="btn btn-sm btn-dark">Search</button>
  </form>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr><th>Ref</th><th>Customer</th><th>Product</th><th>Qty</th><th>Needed by</th><th>Status</th><th>Received</th><th></th></tr>
      </thead>
      <tbody>
      @forelse ($orders as $order)
        <tr>
          <td class="fw-semibold">{{ $order->reference }}</td>
          <td>{{ $order->full_name }}<div class="small text-muted">{{ $order->phone }}</div></td>
          <td>{{ $order->product_name }}<div class="small text-muted">{{ $order->category }}</div></td>
          <td>{{ number_format($order->quantity) }}</td>
          <td>{{ $order->required_date->format('d M Y') }}</td>
          <td><span class="badge text-bg-{{ $badge[$order->status] ?? 'secondary' }}">{{ $order->statusLabel() }}</span></td>
          <td class="small text-muted">{{ $order->created_at->diffForHumans() }}</td>
          <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-dark">Open</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted py-5">No orders yet.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
@endsection
