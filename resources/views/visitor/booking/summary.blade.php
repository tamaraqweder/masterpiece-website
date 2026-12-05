@extends('layouts.visitor')

@section('title', 'Booking Summary')

@section('content')

<div class="booking-container">

    <h1>Booking Summary</h1>

    <p>Please review your booking details.</p>

    @if($errors->any())
        <div class="error-message">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="booking-details">

        <h2>Visit Details</h2>

        <p>
            <strong>Date:</strong>
            {{ \Carbon\Carbon::parse($slot->start_at)->format('d M Y') }}
        </p>

        <p>
            <strong>Time:</strong>
            {{ \Carbon\Carbon::parse($slot->start_at)->format('h:i A') }}
            -
            {{ \Carbon\Carbon::parse($slot->end_at)->format('h:i A') }}
        </p>

        <p>
            <strong>Total Visitors:</strong>
            {{ $visitorCount }}
        </p>

        <h2>Selected Tickets</h2>

        <div class="booking-table-wrapper">

            <table class="booking-table">

                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($bookingTickets as $ticket)

                        <tr>
                            <td>{{ $ticket['name'] }}</td>
                            <td>{{ $ticket['quantity'] }}</td>
                            <td>{{ number_format($ticket['unit_price'], 3) }} JOD</td>
                            <td>{{ number_format($ticket['subtotal'], 3) }} JOD</td>
                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="booking-total">

            Total: {{ number_format($totalPrice, 3) }} JOD

        </div>

    </div>


    <form action="{{ route('visitor.booking.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="time_slot_id"
               value="{{ $slot->id }}">

        @foreach($bookingTickets as $ticket)

            <input type="hidden"
                   name="tickets[{{ $ticket['ticket_type_id'] }}]"
                   value="{{ $ticket['quantity'] }}">

        @endforeach

        <div class="booking-actions">

            <a href="{{ route('visitor.booking.index') }}"
               class="booking-back">

                Back

            </a>

            <button type="submit" class="booking-btn">

                Confirm and Continue

            </button>

        </div>

    </form>

</div>

@endsection