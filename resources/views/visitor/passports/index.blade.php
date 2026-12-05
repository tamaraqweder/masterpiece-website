
@extends('layouts.visitor')

@section('title', 'Adventure Passports')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visitor/remaining-base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visitor/passport.css') }}">
@endpush

@section('content')

<div class="booking-container visitor-page passport-page">

    <h1 data-en="Adventure Passports"
        data-ar="جوازات المغامرات">
        Adventure Passports
    </h1>

    <p data-en="Create a passport for your child and start learning adventures."
       data-ar="أنشئ جواز مغامرات لطفلك وابدأ رحلة التعلم والاستكشاف.">
        Create a passport for your child and start learning adventures.
    </p>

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

        <h2 data-en="Create Child Passport"
            data-ar="إنشاء جواز مغامرات للطفل">

            Create Child Passport

        </h2>

        <form action="{{ route('visitor.passports.store') }}"
              method="POST">

            @csrf

            <div>

                <label data-en="Child Name"
                       data-ar="اسم الطفل">

                    Child Name

                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required>

            </div>

            <div>

                <label data-en="Age"
                       data-ar="العمر">

                    Age

                </label>

                <input type="number"
                       name="age"
                       min="0"
                       value="{{ old('age') }}"
                       required>

            </div>

            <button type="submit"
                    class="btn primary"
                    data-en="Create Passport"
                    data-ar="إنشاء الجواز">

                Create Passport

            </button>

        </form>

    </div>


    {{-- Display Passports --}}

    <h2 data-en="My Children"
        data-ar="أطفالي">

        My Children

    </h2>

    <div class="tickets-grid">

        @forelse($passports as $passport)

            <div class="ticket-card">

                <h2 dir="auto">
                    {{ $passport->name }}
                </h2>

                <p>

                    <span data-en="Age:"
                          data-ar="العمر:">

                        Age:

                    </span>

                    {{ $passport->age }}

                </p>

                <p>

                    <span data-en="Level:"
                          data-ar="المستوى:">

                        Level:

                    </span>

                    {{ $passport->current_level }}

                </p>

                <p>

                    <span data-en="Total Points:"
                          data-ar="إجمالي النقاط:">

                        Total Points:

                    </span>

                    {{ $passport->total_points }}

                </p>

                <p>

                    <span data-en="Challenges:"
                          data-ar="التحديات:">

                        Challenges:

                    </span>

                    {{ $passport->ai_challenges_count }}

                </p>

                <p>

                    <span data-en="Rewards:"
                          data-ar="المكافآت:">

                        Rewards:

                    </span>

                    {{ $passport->child_rewards_count }}

                </p>

                <a href="{{ route('visitor.passports.show', $passport->id) }}"
                   class="btn primary"
                   data-en="View Passport"
                   data-ar="عرض الجواز">

                    View Passport

                </a>


                {{-- Update Passport --}}

                <details>

                    <summary data-en="Edit Passport"
                             data-ar="تعديل الجواز">

                        Edit Passport

                    </summary>

                    <form action="{{ route('visitor.passports.update', $passport->id) }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <label data-en="Child Name"
                               data-ar="اسم الطفل">

                            Child Name

                        </label>

                        <input type="text"
                               name="name"
                               value="{{ $passport->name }}"
                               required>

                        <label data-en="Age"
                               data-ar="العمر">

                            Age

                        </label>

                        <input type="number"
                               name="age"
                               min="0"
                               value="{{ $passport->age }}"
                               required>

                        <button type="submit"
                                class="btn primary"
                                data-en="Save Changes"
                                data-ar="حفظ التعديلات">

                            Save Changes

                        </button>

                    </form>

                </details>


                {{-- Delete Passport --}}

                <form action="{{ route('visitor.passports.destroy', $passport->id) }}"
                      method="POST"
                      data-confirm-en="Delete this passport?"
                      data-confirm-ar="هل أنت متأكد من رغبتك في حذف هذا الجواز؟">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn danger"
                            data-en="Delete Passport"
                            data-ar="حذف الجواز">

                        Delete Passport

                    </button>

                </form>

            </div>

        @empty

            <p data-en="No child passports found. Create your first passport!"
               data-ar="لا توجد جوازات مغامرات للأطفال. أنشئ جوازك الأول!">

                No child passports found. Create your first passport!

            </p>

        @endforelse

    </div>


    {{-- Pagination --}}

    <div class="pagination-container">

        {{ $passports->links('components.pagination.visitor') }}

    </div>

</div>

@endsection
