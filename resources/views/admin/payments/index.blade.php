@extends('layouts.dashboard')

@section('title', 'Payments')

@section('content')

<div class="payments-page">

    {{-- Page Header --}}

    <div class="nx-page-header">
        <h1>Payments</h1>
        <p>View and manage museum payments.</p>
    </div>


    {{-- Statistics --}}

    <div class="payments-stats">

        <div class="payment-stat-card stat-total">
            <p>Total Payments</p>
            <h2 class="mvc-translate">{{ $totalPayments }}</h2>
        </div>

        <div class="payment-stat-card stat-revenue">
            <p>Total Revenue</p>
            <h2 class="mvc-price">
                {{ number_format($totalRevenue, 3) }} JOD
            </h2>
        </div>

        <div class="payment-stat-card stat-pending">
            <p>Pending Payments</p>
            <h2 class="mvc-translate">{{ $pendingPayments }}</h2>
        </div>

        <div class="payment-stat-card stat-failed">
            <p>Failed Payments</p>
            <h2 class="mvc-translate">{{ $failedPayments }}</h2>
        </div>

    </div>


    {{-- Payments Panel --}}

    <div class="payments-panel">

        <div class="payments-panel-header">
            <h3>All Payments</h3>
            <p>View payment transactions and their status.</p>
        </div>


        {{-- Filters --}}

        <form method="GET"
              action="{{ route('admin.payments.index') }}"
              class="payments-filters">

            <div class="payment-filter-group">
                <label>Search</label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name or booking number">
            </div>

            <div class="payment-filter-group">
                <label>Status</label>

                <select name="status">

                    <option value="">All Statuses</option>

                    @foreach(['pending', 'paid', 'failed', 'cancelled'] as $item)

                        <option value="{{ $item }}"
                            @selected($status === $item)>

                            {{ ucfirst($item) }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="payment-filter-group">
                <label>Date</label>

                <input type="date"
                       name="date"
                       value="{{ $date }}">
            </div>

            <div class="payment-filter-group">
                <label>Sort By</label>

                <select name="sortDirection">

                    <option value="desc"
                        @selected($sortDirection === 'desc')>
                        Newest First
                    </option>

                    <option value="asc"
                        @selected($sortDirection === 'asc')>
                        Oldest First
                    </option>

                </select>
            </div>

            <button type="submit" class="payment-filter-btn">
                Apply
            </button>

            <a href="{{ route('admin.payments.index') }}"
               class="payment-reset-btn mvc-translate">
                Reset
            </a>

        </form>


        {{-- Payments Table --}}

        <div class="payments-table-wrapper">

            <table class="payments-table">

                <thead>
                    <tr>
                        <th>Booking Number</th>
                        <th>Visitor Name</th>
                        <th>Amount</th>
                        <th>Currency</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>

                            <td>
                                {{ $payment->booking?->booking_number ?? '-' }}
                            </td>

                            <td>
                                {{ $payment->booking?->user?->name ?? '-' }}
                            </td>

                            <td class="payment-amount mvc-translate">
                                {{ number_format($payment->amount, 3) }}
                            </td>

                            <td class="mvc-translate">
                                {{ $payment->currency }}
                            </td>

                            <td>
                                <span class="payment-status mvc-translate status-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </td>

                            <td class="mvc-translate">
                                {{ $payment->paid_at?->format('Y-m-d H:i') ?? '-' }}
                            </td>

                            <td>

                                <button type="button"
                                        class="payment-view-btn"
                                        data-dialog="payment-{{ $payment->id }}">
                                    View
                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="payments-empty">
                                No payments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


      {{-- Pagination --}}

@if($payments->hasPages())

    <div class="payments-pagination">

        <p class="payments-pagination-info">
            Showing {{ $payments->firstItem() }}
            to {{ $payments->lastItem() }}
            of {{ $payments->total() }} results
        </p>

        <div class="payments-pagination-links">

            {{-- Previous --}}

            @if($payments->onFirstPage())
                <span class="pagination-disabled">Previous</span>
            @else
                <a href="{{ $payments->previousPageUrl() }}">Previous</a>
            @endif

            {{-- Page Numbers --}}

            @for($page = max(1, $payments->currentPage() - 2);
                 $page <= min($payments->lastPage(), $payments->currentPage() + 2);
                 $page++)

                @if($page == $payments->currentPage())
                    <span class="pagination-active">{{ $page }}</span>
                @else
                    <a href="{{ $payments->url($page) }}">{{ $page }}</a>
                @endif

            @endfor

            {{-- Next --}}

            @if($payments->hasMorePages())
                <a href="{{ $payments->nextPageUrl() }}">Next</a>
            @else
                <span class="pagination-disabled">Next</span>
            @endif

        </div>

    </div>

@endif



    </div>


    {{-- Payment Details --}}

    @foreach($payments as $payment)

        <dialog id="payment-{{ $payment->id }}"
                class="payment-modal">

            <div class="payment-modal-header">
                <h2>Payment Details</h2>

                <button type="button"
                        class="payment-close-btn"
                        aria-label="Close">
                    &times;
                </button>
            </div>

            <div class="payment-details">

                <div class="payment-detail-item">
                    <label>Payment ID</label>
                    <span>{{ $payment->id }}</span>
                </div>

                <div class="payment-detail-item">
                    <label>Booking Number</label>
                    <span>
                        {{ $payment->booking?->booking_number ?? '-' }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Visitor Name</label>
                    <span>
                        {{ $payment->booking?->user?->name ?? '-' }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Amount</label>
                    <span class="mvc-price">
                        {{ number_format($payment->amount, 3) }}
                        {{ $payment->currency }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Status</label>
                    <span class="mvc-translate">
                        {{ ucfirst($payment->status) }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Stripe Payment ID</label>
                    <span>
                        {{ $payment->stripe_payment_intent_id ?? '-' }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Paid At</label>
                    <span class="mvc-translate">
                        {{ $payment->paid_at?->format('Y-m-d H:i') ?? '-' }}
                    </span>
                </div>

                <div class="payment-detail-item">
                    <label>Created At</label>
                    <span class="mvc-translate">
                        {{ $payment->created_at->format('Y-m-d H:i') }}
                    </span>
                </div>

            </div>

        </dialog>

    @endforeach

</div>

@endsection


@push('styles')
    <link rel="stylesheet"
          href="{{ asset('css/admin/payments.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin/payments.js') }}"></script>
@endpush