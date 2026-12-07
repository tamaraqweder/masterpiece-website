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


{{-- Messages --}}

@if(session('success'))
    <div class="table-card"
         style="background: #dcefff; margin-bottom: 15px;">

        {{ session('success') }}

    </div>
@endif

@if($errors->any())
    <div class="table-card"
         style="background: #ffe1da; margin-bottom: 15px;">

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


{{-- Search & Filters --}}

<div class="table-card" style="margin-bottom: 15px;">

    <div class="section-heading">
        <h2>Search & Filters</h2>
        <p>Find and filter visitor bookings.</p>
    </div>

    <form method="GET"
          action="{{ route('staff.queue.index') }}"
          style="display: flex; gap: 12px; flex-wrap: wrap; align-items: end;">

        <div>
            <label>Search</label>
            <br>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Name or booking number"
                   style="padding: 9px;">
        </div>

        <div>
            <label>Visit Date</label>
            <br>

            <input type="date"
                   name="date"
                   value="{{ $date }}"
                   style="padding: 9px;">
        </div>

        <div>
            <label>Status</label>
            <br>

            <select name="status" style="padding: 9px;">

                <option value="all"
                    @selected($status === 'all')>
                    All Statuses
                </option>

                <option value="waiting"
                    @selected($status === 'waiting')>
                    Waiting
                </option>

                <option value="inside"
                    @selected($status === 'inside')>
                    Inside
                </option>

            </select>
        </div>

        <div>
            <label>Sort By</label>
            <br>

            <select name="sort" style="padding: 9px;">

                <option value="asc"
                    @selected($sort === 'asc')>
                    Oldest First
                </option>

                <option value="desc"
                    @selected($sort === 'desc')>
                    Newest First
                </option>

            </select>
        </div>

        <button type="submit"
                style="background: #20354b;
                       color: white;
                       border: none;
                       padding: 10px 15px;
                       border-radius: 6px;
                       cursor: pointer;">

            Apply Filters

        </button>

        <a href="{{ route('staff.queue.index') }}"
           style="padding: 10px 15px;
                  background: #faf7f1;
                  border: 1px solid #e6e0d7;
                  border-radius: 6px;
                  color: #20354b;">

            Reset

        </a>

    </form>

</div>


{{-- Waiting Queue --}}

@if($status === 'all' || $status === 'waiting')

<div class="table-card" style="margin-bottom: 15px;">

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
                    <th>Visit Date</th>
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

                        <td>{{ $booking->timeSlot?->start_at ?? '-' }}</td>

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
                        <td colspan="7" class="empty-state">
                            No waiting bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $waitingBookings->links('components.pagination.visitor') }}

    </div>

</div>

@endif


{{-- Inside Visitors --}}

@if($status === 'all' || $status === 'inside')

<div class="table-card">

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
                    <th>Visit Date</th>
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

                        <td>{{ $booking->timeSlot?->start_at ?? '-' }}</td>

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
                        <td colspan="7" class="empty-state">
                            No inside bookings found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination-container">

        {{ $insideBookings->links('components.pagination.visitor') }}

    </div>

</div>

@endif

@endsection