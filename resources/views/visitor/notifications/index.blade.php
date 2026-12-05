@extends('layouts.visitor')

@section('title', 'Notifications')

@section('content')

<div class="booking-container">

    <h1>Notifications</h1>
    <p>Stay updated with your museum visits and activities.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="stats-grid">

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

    @if($unreadNotifications > 0)

        <form method="POST"
              action="{{ route('visitor.notifications.readAll') }}">

            @csrf
            @method('PATCH')

            <button type="submit" class="btn btn-primary">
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

                <span>Unread</span>

                <form method="POST"
                      action="{{ route('visitor.notifications.read', $notification->id) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-primary">
                        Mark as Read
                    </button>

                </form>

            @endif

        </div>

    @empty

        <p>You have no notifications yet.</p>

    @endforelse

    {{ $notifications->links() }}

</div>

@endsection