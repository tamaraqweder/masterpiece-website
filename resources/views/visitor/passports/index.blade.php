@extends('layouts.visitor')

@section('title', 'Adventure Passports')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/masterpiece/visitor-pages.css') }}">
@endpush

@section('content')

<div class="vk-page vk-passports">

    @include('visitor.partials.hero', [
        'tone' => 'sun',
        'art' => 'passport',
        'photo' => 'exhibits/stars-space.jpg',
        'script' => ['Every visit, a new stamp', 'كل زيارة، ختم جديد'],
        'title' => ['Adventure Passports', 'جوازات المغامرات'],
        'lead' => ['Create a passport for your child and start learning adventures.', 'أنشئ جواز مغامرات لطفلك وابدأ رحلة التعلم والاستكشاف.'],
    ])

    @if(session('success'))
        <div data-cmj-popup="success" hidden>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div data-cmj-popup="error" hidden>
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="vk-body">

        <div class="vk-section-head">
            <h2 data-en="My Children" data-ar="أطفالي">My Children</h2>
        </div>

        <div class="vk-shelf">

            {{-- Create Passport: a blank booklet --}}
            <section class="vk-booklet vk-booklet--blank">
                <div class="vk-booklet-cover">
                    <span class="vk-crest" aria-hidden="true">+</span>
                    <h3 data-en="Create Child Passport"
                        data-ar="إنشاء جواز مغامرات للطفل">
                        Create Child Passport
                    </h3>
                </div>

                <form action="{{ route('visitor.passports.store') }}"
                      method="POST"
                      class="vk-form">
                    @csrf

                    <label class="vk-field">
                        <span data-en="Child Name" data-ar="اسم الطفل">Child Name</span>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               required>
                    </label>

                    <label class="vk-field">
                        <span data-en="Age" data-ar="العمر">Age</span>
                        <input type="number"
                               name="age"
                               min="0"
                               value="{{ old('age') }}"
                               required>
                    </label>

                    <button type="submit"
                            class="vk-btn vk-btn--ink vk-btn--block"
                            data-en="Create Passport"
                            data-ar="إنشاء الجواز">
                        Create Passport
                    </button>
                </form>
            </section>

            {{-- Display Passports --}}
            @forelse($passports as $passport)

                <article class="vk-booklet">

                    <div class="vk-booklet-cover">
                        <span class="vk-booklet-kicker" data-en="Adventure Passport" data-ar="جواز مغامرات">Adventure Passport</span>
                        <span class="vk-crest" aria-hidden="true">{{ mb_substr($passport->name, 0, 1) }}</span>
                        <h3 dir="auto">{{ $passport->name }}</h3>
                        <span class="vk-booklet-level">
                            <span data-en="Level:" data-ar="المستوى:">Level:</span>
                            {{ $passport->current_level }}
                        </span>
                    </div>

                    <dl class="vk-booklet-page">
                        <div>
                            <dt data-en="Age:" data-ar="العمر:">Age:</dt>
                            <dd>{{ $passport->age }}</dd>
                        </div>
                        <div>
                            <dt data-en="Total Points:" data-ar="إجمالي النقاط:">Total Points:</dt>
                            <dd>{{ $passport->total_points }}</dd>
                        </div>
                        <div>
                            <dt data-en="Challenges:" data-ar="التحديات:">Challenges:</dt>
                            <dd>{{ $passport->ai_challenges_count }}</dd>
                        </div>
                        <div>
                            <dt data-en="Rewards:" data-ar="المكافآت:">Rewards:</dt>
                            <dd>{{ $passport->child_rewards_count }}</dd>
                        </div>
                    </dl>

                    <div class="vk-booklet-actions">

                        <a href="{{ route('visitor.passports.show', $passport->id) }}"
                       class="vk-eye"
                       title="View Passport" aria-label="View Passport"
                       data-title-en="View Passport" data-title-ar="عرض الجواز"
                       data-label-en="View Passport" data-label-ar="عرض الجواز">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    </a>

                        {{-- Delete Passport --}}
                        <form action="{{ route('visitor.passports.destroy', $passport->id) }}"
                              method="POST"
                              data-confirm-en="Delete this passport?"
                              data-confirm-ar="هل أنت متأكد من رغبتك في حذف هذا الجواز؟">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="vk-btn vk-btn--danger vk-btn--icon"
                                    data-label-en="Delete Passport"
                                    data-label-ar="حذف الجواز"
                                    aria-label="Delete Passport"
                                    title="Delete Passport">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                        </form>

                    </div>

                    {{-- Update Passport --}}
                    <details class="vk-drawer">
                        <summary data-en="Edit Passport" data-ar="تعديل الجواز">Edit Passport</summary>

                        <form action="{{ route('visitor.passports.update', $passport->id) }}"
                              method="POST"
                              class="vk-form">
                            @csrf
                            @method('PUT')

                            <label class="vk-field">
                                <span data-en="Child Name" data-ar="اسم الطفل">Child Name</span>
                                <input type="text"
                                       name="name"
                                       value="{{ $passport->name }}"
                                       required>
                            </label>

                            <label class="vk-field">
                                <span data-en="Age" data-ar="العمر">Age</span>
                                <input type="number"
                                       name="age"
                                       min="0"
                                       value="{{ $passport->age }}"
                                       required>
                            </label>

                            <button type="submit"
                                    class="vk-btn vk-btn--ink"
                                    data-en="Save Changes"
                                    data-ar="حفظ التعديلات">
                                Save Changes
                            </button>
                        </form>
                    </details>

                </article>

            @empty

                <p class="vk-shelf-empty"
                   data-en="No child passports found. Create your first passport!"
                   data-ar="لا توجد جوازات مغامرات للأطفال. أنشئ جوازك الأول!">
                    No child passports found. Create your first passport!
                </p>

            @endforelse

        </div>

        {{-- Pagination --}}
        <div class="vk-pager">
            {{ $passports->links('components.pagination.visitor') }}
        </div>

    </div>

</div>

@endsection
