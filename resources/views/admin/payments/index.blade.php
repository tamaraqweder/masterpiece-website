@extends('layouts.dashboard')

@section('title', 'Payments')

@section('content')

<div class="payments-page">

    <div class="nx-page-header">
        <h1>Payments</h1>
        <p>View and manage museum payments.</p>
    </div>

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

    <div class="payments-panel">

        <div class="payments-panel-header">
            <h3>All Payments</h3>
            <p>View payment transactions and their status.</p>
        </div>

        <form method="GET"
              action="{{ route('admin.payments.index') }}"
              class="payments-filters auto-filter-form">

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

            <input type="hidden"
                   name="per_page"
                   value="{{ $payments->perPage() }}">

            <a href="{{ route('admin.payments.index') }}"
               class="payment-reset-btn mvc-translate">
                Reset
            </a>

        </form>

        <div class="payments-table-wrapper">

            <table class="payments-table">

                <thead>
                    <tr>
                        <th>Booking No.</th>
                        <th>Visitor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($payments as $payment)

                        <tr>

                            <td title="{{ $payment->booking?->booking_number }}">

                                {{ $payment->booking
                                    ? \Illuminate\Support\Str::limit($payment->booking->booking_number, 12)
                                    : 'Not available' }}

                            </td>

                            <td>
                                {{ $payment->booking?->user?->name ?? 'Not available' }}
                            </td>

                            <td class="payment-amount mvc-price">

                                {{ number_format($payment->amount, 3) }}
                                {{ $payment->currency }}

                            </td>

                            <td>

                                <span class="payment-status mvc-translate status-{{ $payment->status }}">
                                    {{ ucfirst($payment->status) }}
                                </span>

                            </td>

                            <td>

                                <div class="admin-actions">

                                    <a href="{{ route('admin.payments.show', $payment->id) }}"
                                       class="admin-action-btn action-view mp-eye" title="View" aria-label="View">
    <svg class="mp-eye-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
</a>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="payments-empty">
                                No payments found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <x-pagination.admin :paginator="$payments" />

    </div>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin/payments.css') }}">
@endpush
