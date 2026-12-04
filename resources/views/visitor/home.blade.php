<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Home | CMJ Q</title>

    <link rel="stylesheet" href="{{ asset('landing/css/app.css') }}">
</head>

<body>

    <!-- Welcome -->

    <h1>Welcome, {{ $user->name }}</h1>

    <p>Welcome to Children's Museum Jordan</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <hr>

    <!-- Booking Statistics -->

    <h2>My Booking Statistics</h2>

    <p>Total Bookings: {{ $totalBookings }}</p>

    <p>Confirmed Bookings: {{ $confirmedBookings }}</p>

    <p>Completed Bookings: {{ $completedBookings }}</p>

    <p>Cancelled Bookings: {{ $cancelledBookings }}</p>

    <hr>

    <!-- Upcoming Booking -->

    <h2>Upcoming Booking</h2>

    @if ($upcomingBooking)

        <p>Booking Number: {{ $upcomingBooking->booking_number }}</p>

        <p>Start: {{ $upcomingBooking->start_at }}</p>

        <p>End: {{ $upcomingBooking->end_at }}</p>

        <p>Visitors: {{ $upcomingBooking->visitor_count }}</p>

        <p>Status: {{ $upcomingBooking->status }}</p>

    @else

        <p>You have no upcoming bookings.</p>

    @endif

    <hr>

    <!-- Available Time Slots -->

    <h2>Available Time Slots</h2>

    @forelse ($availableSlots as $slot)

        <div>

            <p>Start: {{ $slot->start_at }}</p>

            <p>End: {{ $slot->end_at }}</p>

            <p>Capacity: {{ $slot->capacity }}</p>

            <p>Available Places: {{ $slot->remaining_capacity }}</p>

        </div>

        <hr>

    @empty

        <p>No available time slots.</p>

    @endforelse

    <!-- Digital Adventure Passport -->

    <h2>Digital Adventure Passport</h2>

    <p>Total Children: {{ $totalChildren }}</p>

    <p>Total Points: {{ $totalPoints }}</p>

    @forelse ($childPassports as $child)

        <div>

            <h3>{{ $child->name }}</h3>

            <p>Age: {{ $child->age }}</p>

            <p>Points: {{ $child->total_points }}</p>

            <p>Level: {{ $child->current_level }}</p>

        </div>

    @empty

        <p>No child passports yet.</p>

    @endforelse

    <hr>

    <!-- Rewards -->

    <h2>My Rewards</h2>

    <p>Total Rewards: {{ $totalRewards }}</p>

    <p>Earned Rewards: {{ $earnedRewards }}</p>

    <p>Received Rewards: {{ $receivedRewards }}</p>

    <hr>

    <!-- Notifications -->

    <h2>Notifications ({{ $unreadNotifications }})</h2>

    @forelse ($recentNotifications as $notification)

        <div>

            <h3>{{ $notification->title }}</h3>

            <p>{{ $notification->message }}</p>

            @if (!$notification->is_read)

                <span>New</span>

            @endif

        </div>

    @empty

        <p>No notifications yet.</p>

    @endforelse

    <hr>

    <!-- Active Campaigns -->

    <h2>Museum Campaigns</h2>

    @forelse ($activeCampaigns as $campaign)

        <div>

            <h3>{{ $campaign->title }}</h3>

            <p>{{ $campaign->description }}</p>

            <p>Start Date: {{ $campaign->start_date }}</p>

            <p>End Date: {{ $campaign->end_date }}</p>

        </div>

    @empty

        <p>No active campaigns.</p>

    @endforelse

</body>
</html>