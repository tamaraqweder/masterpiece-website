@extends('layouts.staff')

@section('title', 'Queue Management')

@section('content')

<div class="page-heading">

    <div>
        <span class="eyebrow">STAFF PORTAL</span>
        <h1>Queue Management</h1>
        <p>Manage waiting and inside visitors.</p>
    </div>

</div>


{{-- Success Message --}}

@if(session('success'))

    <div class="table-card"
         style="margin-bottom: 15px; background: #dcefff;">

        {{ session('success') }}

    </div>

@endif


{{-- Error Messages --}}

@if($errors->any())

    <div class="table-card"
         style="margin-bottom: 15px; background: #ffe1da;">

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>

@endif


{{-- Statistics --}}

<div class="stats-grid">

    <div class="stat-card yellow">
        <p>Waiting Bookings</p>
        <h2>{{ $waitingCount }}</h2>
    </div>

    <div class="stat-card yellow">
        <p>Waiting Visitors</p>
        <h2>{{ $waitingVisitors }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Inside Bookings</p>
        <h2>{{ $insideCount }}</h2>
    </div>

    <div class="stat-card sky">
        <p>Inside Visitors</p>
        <h2>{{ $insideVisitors }}</h2>
    </div>

</div>


{{-- Waiting Queue --}}

<div class="table-card">

    <div class="section-heading">

        <h2>Waiting Queue</h2>

        <p>Visitors waiting to enter the museum.</p>

    </div>

    <div class="table-responsive">

        <table>

            <thead>

                <tr>
                    <th>Booking Number</th>
                    <th>Visitor Name</th>
                    <th>Visitors</th>
                    <th>Check-in Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($waitingBookings as $booking)

                    <tr>

                        <td>{{ $booking->booking_number }}</td>

                        <td>
                            {{ $booking->user?->name ?? 'Unavailable' }}
                        </td>

                        <td>{{ $booking->visitor_count }}</td>

                        <td>{{ $booking->check_in_time }}</td>

                        <td>
                            <span class="status waiting">
                                Waiting
                            </span>
                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('staff.queue.allowEntry', $booking->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        style="background: #20354b;
                                               color: white;
                                               padding: 8px 14px;
                                               border: none;
                                               border-radius: 6px;
                                               cursor: pointer;">

                                    Allow Entry

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="empty-state">
                            No waiting bookings.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $waitingBookings->withQueryString()->links('components.pagination.visitor') }}

    </div>

</div>


{{-- Inside Visitors --}}

<div class="table-card" style="margin-top: 15px;">

    <div class="section-heading">

        <h2>Inside Visitors</h2>

        <p>Visitors currently inside the museum.</p>

    </div>

    <div class="table-responsive">

        <table>

            <thead>

                <tr>
                    <th>Booking Number</th>
                    <th>Visitor Name</th>
                    <th>Visitors</th>
                    <th>Entry Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

            </thead>

            <tbody>

                @forelse($insideBookings as $booking)

                    <tr>

                        <td>{{ $booking->booking_number }}</td>

                        <td>
                            {{ $booking->user?->name ?? 'Unavailable' }}
                        </td>

                        <td>{{ $booking->visitor_count }}</td>

                        <td>{{ $booking->entry_time }}</td>

                        <td>

                            <span class="status inside">
                                Inside
                            </span>

                        </td>

                        <td>

                            <form method="POST"
                                  action="{{ route('staff.queue.completeVisit', $booking->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        style="background: #20354b;
                                               color: white;
                                               padding: 8px 14px;
                                               border: none;
                                               border-radius: 6px;
                                               cursor: pointer;">

                                    Complete Visit

                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="empty-state">
                            No visitors inside.
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $insideBookings->withQueryString()->links('components.pagination.visitor') }}

    </div>

</div>

@endsection