
@extends('layouts.visitor')

@section('title', 'Notifications')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/notifications.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page notifications-page">

    <h1>Notifications</h1>

    <p>Stay updated with your museum visits and activities.</p>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    {{-- Statistics --}}

    <div class="stats-grid metric-grid">

        <div class="stat-card">
            <h3>Total Notifications</h3>
            <h2>{{ $totalNotifications }}</h2>
        </div>

        <div class="stat-card">
            <h3>Unread</h3>
            <h2>{{ $unreadNotifications }}</h2>
        </div>

        <div class="stat-card">
            <h3>Read</h3>
            <h2>{{ $readNotifications }}</h2>
        </div>

    </div>

    {{-- Mark All as Read --}}

    @if($unreadNotifications > 0)

        <form method="POST"
              action="{{ route('visitor.notifications.readAll') }}">

            @csrf
            @method('PATCH')

            <button type="submit" class="btn primary">
                Mark All as Read
            </button>

        </form>

    @endif

    <h2>All Notifications</h2>

    @forelse($notifications as $notification)

        <div class="booking-card">

            <h3>{{ $notification->title }}</h3>

            <p>{{ $notification->message }}</p>

            <p>
                {{ $notification->created_at?->format('d M Y - h:i A') }}
            </p>

            @if($notification->is_read)

                <span>Read</span>

            @else

                <span class="status-text">Unread</span>

                <form method="POST"
                      action="{{ route('visitor.notifications.read', $notification->id) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn primary">
                        Mark as Read
                    </button>

                </form>

            @endif

        </div>

    @empty

        <div class="booking-card">
            <p>You have no notifications yet.</p>
        </div>

    @endforelse

    <div class="pagination-container">
        {{ $notifications->links('components.pagination.visitor') }}
    </div>

</div>

@endsection

