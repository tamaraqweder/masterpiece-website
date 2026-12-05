
@extends('layouts.visitor')

@section('title', 'Adventure Passports')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/passport.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page passport-page">

    <h1>Adventure Passports</h1>
    <p>Create a passport for your child and start learning adventures.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Create Passport --}}

    <div class="booking-details">

        <h2>Create Child Passport</h2>

        <form action="{{ route('visitor.passports.store') }}" method="POST">

            @csrf

            <div>
                <label>Child Name</label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required>
            </div>

            <div>
                <label>Age</label>

                <input type="number"
                       name="age"
                       min="0"
                       value="{{ old('age') }}"
                       required>
            </div>

            <button type="submit" class="btn primary">
                Create Passport
            </button>

        </form>

    </div>

    {{-- Display Passports --}}

    <h2>My Children</h2>

    <div class="tickets-grid">

        @forelse($passports as $passport)

            <div class="ticket-card">

                <h2>{{ $passport->name }}</h2>

                <p>Age: {{ $passport->age }}</p>

                <p>Level: {{ $passport->current_level }}</p>

                <p>Total Points: {{ $passport->total_points }}</p>

                <p>Challenges: {{ $passport->ai_challenges_count }}</p>

                <p>Rewards: {{ $passport->child_rewards_count }}</p>

                <a href="{{ route('visitor.passports.show', $passport->id) }}"
                   class="btn primary">
                    View Passport
                </a>

                {{-- Update Passport --}}

                <details>

                    <summary>Edit Passport</summary>

                    <form action="{{ route('visitor.passports.update', $passport->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <label>Child Name</label>

                        <input type="text"
                               name="name"
                               value="{{ $passport->name }}"
                               required>

                        <label>Age</label>

                        <input type="number"
                               name="age"
                               min="0"
                               value="{{ $passport->age }}"
                               required>

                        <button type="submit" class="btn primary">
                            Save Changes
                        </button>

                    </form>

                </details>

                {{-- Delete Passport --}}

                <form action="{{ route('visitor.passports.destroy', $passport->id) }}"
                      method="POST"
                      onsubmit="return confirm('Delete this passport?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn danger">
                        Delete Passport
                    </button>

                </form>

            </div>

        @empty

            <p>No child passports found. Create your first passport!</p>

        @endforelse

    </div>

    <div class="pagination-container">
        {{ $passports->links('components.pagination.visitor') }}
    </div>

</div>

@endsection

