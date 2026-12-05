@extends('layouts.visitor')

@section('title', 'Book a Visit')

@section('content')

<div class="booking-container">

    <h1>Book a Visit</h1>

    <p>Select your preferred time and tickets.</p>

    {{-- Error Messages --}}

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif


    <form action="{{ route('visitor.booking.summary') }}"
          method="POST">

        @csrf

        {{-- Select Time Slot --}}

        <h2>1. Select Time Slot</h2>

        <div class="slots-grid">

            @forelse($timeSlots as $slot)

                <label class="slot-card">

                    <input type="radio"
                           name="time_slot_id"
                           value="{{ $slot->id }}"
                           @checked(old('time_slot_id', request('time_slot_id')) == $slot->id)
                           required>

                    <h3>
                        {{ \Carbon\Carbon::parse($slot->start_at)->format('D, d M Y') }}
                    </h3>

                    <p>
                        {{ \Carbon\Carbon::parse($slot->start_at)->format('h:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($slot->end_at)->format('h:i A') }}
                    </p>

                    <span>
                        {{ $slot->remaining_capacity }} places available
                    </span>

                </label>

            @empty

                <p>No available time slots.</p>

            @endforelse

        </div>


        {{-- Select Tickets --}}

        <h2>2. Select Tickets</h2>

        <div class="tickets-grid">

            @forelse($ticketTypes as $ticket)

                <div class="ticket-card">

                    <h3>{{ $ticket->name }}</h3>

                    <p>{{ $ticket->description }}</p>

                    <strong>
                        {{ number_format($ticket->price, 3) }} JOD
                    </strong>

                    <label>Quantity</label>

                    <input type="number"
                           name="tickets[{{ $ticket->id }}]"
                           value="{{ old('tickets.' . $ticket->id, 0) }}"
                           min="0"
                           required>

                </div>

            @empty

                <p>No available ticket types.</p>

            @endforelse

        </div>


        {{-- Continue Button --}}

        <button type="submit"
                class="booking-btn"
                @disabled($timeSlots->isEmpty() || $ticketTypes->isEmpty())>

            Continue to Summary

        </button>

    </form>

</div>

@endsection