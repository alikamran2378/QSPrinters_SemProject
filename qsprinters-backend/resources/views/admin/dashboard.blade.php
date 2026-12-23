@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <p class="text-uppercase small mb-1"
           style="color:#67d5e8;letter-spacing:.13em">
            Overview
        </p>

        <h3 class="mb-1">
            Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, Admin
        </h3>

        <p class="text-muted mb-0">
            Here is what is happening at QS Printers today.
        </p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.orders.index') }}"
           class="btn btn-outline-info">
            <i class="bi bi-receipt me-1"></i>
            View orders
        </a>

        <a href="{{ route('admin.products.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Add product
        </a>
    </div>
</div>


{{-- Statistics Cards --}}

<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="card admin-stat h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted small">Total orders</span>
                    <span class="stat-icon">
                        <i class="bi bi-bag-check"></i>
                    </span>
                </div>

                <div class="display-6 fw-bold mt-2">
                    {{ number_format($totalOrders) }}
                </div>

                <div class="small text-muted mt-1">
                    All-time customer requests
                </div>
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card admin-stat h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted small">Needs attention</span>
                    <span class="stat-icon">
                        <i class="bi bi-bell"></i>
                    </span>
                </div>

                <div class="display-6 fw-bold mt-2">
                    {{ number_format($newOrders) }}
                </div>

                <div class="small text-muted mt-1">
                    New or under review
                </div>
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card admin-stat h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted small">Completed orders</span>
                    <span class="stat-icon">
                        <i class="bi bi-check2-circle"></i>
                    </span>
                </div>

                <div class="display-6 fw-bold mt-2">
                    {{ number_format($completedOrders) }}
                </div>

                <div class="small text-muted mt-1">
                    Successfully completed
                </div>
            </div>
        </div>
    </div>


    <div class="col-6 col-xl-3">
        <div class="card admin-stat h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="text-muted small">Active products</span>
                    <span class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>

                <div class="display-6 fw-bold mt-2">
                    {{ number_format($activeProducts) }}
                </div>

                <div class="small text-muted mt-1">
                    Visible in customer catalog
                </div>
            </div>
        </div>
    </div>

</div>


{{-- Charts and Order Status --}}

<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <section class="admin-panel p-3 p-lg-4 h-100">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="mb-1">Order activity</h5>
                    <p class="text-muted small mb-0">
                        Orders received over the last six months
                    </p>
                </div>

                <span class="badge rounded-pill text-bg-info">
                    6 months
                </span>
            </div>

            <div class="d-flex align-items-end justify-content-around gap-2"
                 style="height:190px;border-bottom:1px solid #40566d">

                @foreach($months as $month)

                    <div class="d-flex flex-column align-items-center justify-content-end h-100 flex-fill"
                         style="max-width:75px">

                        <span class="small mb-2">
                            {{ $month['count'] }}
                        </span>

                        <div class="admin-chart-bar w-100"
                             style="height:{{ max(5, ($month['count'] / $maxMonthly) * 125) }}px"
                             title="{{ $month['count'] }} orders">
                        </div>

                        <span class="small text-muted mt-2">
                            {{ $month['label'] }}
                        </span>

                    </div>

                @endforeach

            </div>

        </section>
    </div>


    <div class="col-lg-4">
        <section class="admin-panel p-3 p-lg-4 h-100">

            <h5 class="mb-1">Order status</h5>

            <p class="text-muted small mb-3">
                Current workload breakdown
            </p>

            @php
                $statusColors = [
                    'new' => '#67d5e8',
                    'reviewing' => '#60a5fa',
                    'quoted' => '#fbbf24',
                    'confirmed' => '#34d399',
                    'completed' => '#94a3b8',
                    'cancelled' => '#fb7185'
                ];
            @endphp

            @foreach(\App\Models\CustomOrder::STATUSES as $key => $label)

                <div class="mb-3">

                    <div class="d-flex justify-content-between small mb-1">
                        <span>{{ $label }}</span>

                        <strong>
                            {{ $statusCounts[$key] ?? 0 }}
                        </strong>
                    </div>

                    <div class="progress"
                         style="height:7px;background:#304357">

                        <div class="progress-bar"
                             style="
                                width:{{ $totalOrders ? (($statusCounts[$key] ?? 0) / $totalOrders) * 100 : 0 }}%;
                                background:{{ $statusColors[$key] ?? '#94a3b8' }}
                             ">
                        </div>

                    </div>

                </div>

            @endforeach

        </section>
    </div>

</div>


{{-- Recent Orders and Quick Overview --}}

<div class="row g-3">

    <div class="col-lg-8">

        <section class="admin-panel p-3 p-lg-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h5 class="mb-1">Recent orders</h5>

                    <p class="text-muted small mb-0">
                        Latest customer requests
                    </p>
                </div>

                <a href="{{ route('admin.orders.index') }}"
                   class="btn btn-sm btn-outline-info">

                    All orders
                    <i class="bi bi-arrow-right"></i>

                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentOrders as $order)

                            @php
                                $colors = [
                                    'new' => 'primary',
                                    'reviewing' => 'info',
                                    'quoted' => 'warning',
                                    'confirmed' => 'success',
                                    'completed' => 'secondary',
                                    'cancelled' => 'danger'
                                ];
                            @endphp

                            <tr>

                                <td class="fw-semibold">
                                    {{ $order->reference }}
                                </td>

                                <td>
                                    {{ $order->full_name }}

                                    <div class="small text-muted">
                                        {{ $order->created_at->format('d M Y') }}
                                    </div>
                                </td>

                                <td>
                                    {{ $order->product_name }}
                                </td>

                                <td>
                                    <span class="badge text-bg-{{ $colors[$order->status] ?? 'secondary' }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </td>

                                <td>
                                    <a class="btn btn-sm btn-outline-info"
                                       href="{{ route('admin.orders.show', $order) }}">
                                        Open
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="text-center text-muted py-4">
                                    No orders received yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>


    <div class="col-lg-4">

        <section class="admin-panel p-3 p-lg-4 h-100">

            <h5 class="mb-1">Quick overview</h5>

            <p class="text-muted small mb-3">
                Shortcuts and business summary
            </p>


            <a href="{{ route('admin.products.index') }}"
               class="d-flex align-items-center justify-content-between text-decoration-none py-3 border-bottom"
               style="border-color:#40566d!important">

                <span>
                    <i class="bi bi-box-seam me-2"></i>
                    Manage products
                </span>

                <i class="bi bi-arrow-up-right"></i>

            </a>


            <a href="{{ route('admin.reviews.index') }}"
               class="d-flex align-items-center justify-content-between text-decoration-none py-3 border-bottom"
               style="border-color:#40566d!important">

                <span>
                    <i class="bi bi-star me-2"></i>
                    Customer reviews
                </span>

                <span class="badge text-bg-warning">
                    {{ $pendingReviews }} pending
                </span>

            </a>


            <div class="pt-3">

                <span class="text-muted small">
                    Confirmed/completed quoted value
                </span>

                <div class="h3 mt-1 mb-0">
                    Rs. {{ number_format((float)$quotedTotal, 0) }}
                </div>

                <small class="text-muted">
                    Based on saved quoted prices
                </small>

            </div>

        </section>

    </div>

</div>

@endsection
