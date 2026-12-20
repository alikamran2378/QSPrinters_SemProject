
@extends('admin.layout')

@section('title', 'Customer Reviews')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="mb-1" style="color: #fff !important;">
            Customer Reviews
        </h3>

        <p class="text-muted small mb-0">
            Manage customer feedback and approve reviews to display them on the website.
        </p>
    </div>

    <span class="badge rounded-pill text-bg-info">
        Total Reviews: {{ $reviews->total() }}
    </span>
</div>

<div class="card shadow-sm">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0 text-dark"
                style="--bs-table-color: #212529; --bs-table-hover-color: #212529;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Customer</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($reviews as $review)

                        <tr>

                            {{-- Customer name --}}
                            <td class="ps-3 fw-semibold">
                                {{ $review->customer_name }}
                            </td>

                            {{-- Rating --}}
                            <td>
                                <span class="text-warning">
                                    {{ str_repeat('★', $review->rating) }}
                                </span>

                                <span class="text-muted">
                                    {{ str_repeat('☆', 5 - $review->rating) }}
                                </span>
                            </td>

                            {{-- Review message --}}
                            <td style="min-width: 220px; max-width: 400px;">
                                <div style="
                                    white-space: pre-wrap;
                                    overflow-wrap: anywhere;
                                    color: #e0e8f0;
                                ">
                                    {{ $review->message }}
                                </div>
                            </td>

                            {{-- Review status --}}
                            <td>
                                @php
                                    $statusColor = [
                                        'pending' => 'warning',
                                        'approved' => 'success',
                                        'rejected' => 'danger'
                                    ][$review->status] ?? 'secondary';
                                @endphp

                                <span class="badge text-bg-{{ $statusColor }}">
                                    {{ ucfirst($review->status) }}
                                </span>
                            </td>

                            {{-- Submission date --}}
                            <td class="small text-muted">
                                {{ $review->created_at->format('d M Y') }}
                            </td>

                            {{-- Actions --}}
                            <td class="text-end pe-3">

                                <div class="d-flex flex-wrap justify-content-end gap-2">

                                    @if ($review->status !== 'approved')
                                        <form method="POST"
                                              action="{{ route('admin.reviews.update', $review) }}">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="status"
                                                   value="approved">

                                            <button type="submit"
                                                    class="btn btn-sm btn-success">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Approve
                                            </button>

                                        </form>
                                    @endif

                                    @if ($review->status !== 'rejected')
                                        <form method="POST"
                                              action="{{ route('admin.reviews.update', $review) }}">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden"
                                                   name="status"
                                                   value="rejected">

                                            <button type="submit"
                                                    class="btn btn-sm btn-warning">
                                                <i class="bi bi-x-circle me-1"></i>
                                                Reject
                                            </button>

                                        </form>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('admin.reviews.destroy', $review) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this review?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash me-1"></i>
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-chat-square-text fs-2 d-block mb-2"></i>
                                No customer reviews submitted yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- Pagination --}}
<div class="mt-3">
    {{ $reviews->links('pagination::bootstrap-5') }}
</div>

@endsection
