@extends('layouts.dashboard')

@section('title', 'Manage Time Slots')

@section('content')

<div class="slots-page">

    <div class="nx-page-header">
        <h1>Manage Time Slots</h1>
        <p>Manage museum visiting times and capacity.</p>
    </div>

    <div id="slotsPanel">

        @if(session('success'))
    <div data-cmj-popup="success" hidden>
        {{ session('success') }}
    </div>
@endif

        @if(session('error'))
    <div data-cmj-popup="error" hidden>
        {{ session('error') }}
    </div>
@endif

        @if($errors->any())
    <div data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

        <div class="slots-panel">

                    <div class="slots-panel">
            <h3>Generate Time Slots</h3>
            <p>Select working days and museum opening hours.</p>

            <form method="POST" action="{{ route('admin.time-slots.generate') }}" class="slots-form">
                @csrf

                <div class="slot-field">
                    <label>Start Date</label>
                    <input type="date" name="date_from" value="{{ old('date_from', now()->toDateString()) }}" required>
                </div>

                <div class="slot-field">
                    <label>End Date</label>
                    <input type="date" name="date_to" value="{{ old('date_to', now()->addMonth()->toDateString()) }}" required>
                </div>

                <div class="slot-field">
                    <label>Opening Time</label>
                    <input type="time" name="opening_time" value="{{ old('opening_time', '09:00') }}" required>
                </div>

                <div class="slot-field">
                    <label>Closing Time</label>
                    <input type="time" name="closing_time" value="{{ old('closing_time', '17:00') }}" required>
                </div>

                <div class="slot-field">
                    <label>Capacity per Slot</label>
                    <input type="number" name="capacity" min="1" value="{{ old('capacity', 30) }}" required>
                </div>

                <div class="slot-field">
                    <label>Working Days</label>
                    @foreach([0 => 'Sunday', 1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday'] as $day => $dayName)
                        <label>
                            <input type="checkbox" name="days[]" value="{{ $day }}" @checked(in_array($day, old('days', [0, 1, 2, 3, 4])))>
                            {{ $dayName }}
                        </label>
                    @endforeach
                </div>

                <div class="slot-form-actions">
                    <button type="submit" class="apply-btn">Generate Time Slots</button>
                </div>
            </form>
        </div>
<h3 id="formTitle">Add Time Slot</h3>

            <form id="slotForm"
                  class="slots-form"
                  method="POST"
                  action="{{ route('admin.time-slots.store') }}"
                  data-store-url="{{ route('admin.time-slots.store') }}">

                @csrf

                <input type="hidden" name="_method"
                       id="slotMethod" value="PUT" disabled>

                <div class="slot-field">
                    <label for="date">Date</label>
                    <input type="date" id="date"
                           name="slot_date"
                           value="{{ old('slot_date') }}" required>
                </div>

                <div class="slot-field">
                    <label for="startTime">Start Time</label>
                    <input type="time" id="startTime"
                           name="start_time"
                           value="{{ old('start_time') }}" required>
                </div>

                <div class="slot-field">
                    <label for="endTime">End Time</label>
                    <input type="time" id="endTime"
                           name="end_time"
                           value="{{ old('end_time') }}" required>
                </div>

                <div class="slot-field">
                    <label for="capacity">Capacity</label>
                    <input type="number" id="capacity"
                           name="capacity" min="1"
                           value="{{ old('capacity') }}" required>
                </div>

                <div class="slot-field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="available" @selected(old('status') === 'available')>
                            Available
                        </option>
                        <option value="closed" @selected(old('status') === 'closed')>
                            Closed
                        </option>
                    </select>
                </div>

                <div class="slot-form-actions">
                    <button type="submit" class="apply-btn" id="saveBtn">
                        Add Time Slot
                    </button>

                    <button type="button" class="reset-btn" id="cancelBtn" hidden>
                        Cancel
                    </button>
                </div>

            </form>

        </div>

        <div class="slots-panel">

            <h3>All Time Slots</h3>

            <form method="GET"
                  action="{{ route('admin.time-slots.index') }}"
                  id="filterForm" class="slots-filters auto-filter-form">

                <div class="slot-field">
                    <label for="filterDate">Date</label>
                    <input type="date" id="filterDate"
                           name="date" value="{{ request('date') }}">
                </div>

                <div class="slot-field">
                    <label for="filterStatus">Status</label>
                    <select id="filterStatus" name="status">
                        <option value="">All Statuses</option>
                        <option value="available" @selected(request('status') === 'available')>
                            Available
                        </option>
                        <option value="closed" @selected(request('status') === 'closed')>
                            Closed
                        </option>
                    </select>
                </div>

                <div class="slot-field">
                    <label for="sortDirection">Sort By</label>
                    <select id="sortDirection" name="sortDirection">
                        <option value="desc" @selected($sortDirection === 'desc')>
                            Newest First
                        </option>
                        <option value="asc" @selected($sortDirection === 'asc')>
                            Oldest First
                        </option>
                    </select>
                </div>

                <div class="slot-form-actions">
                    

                    <a href="{{ route('admin.time-slots.index') }}"
                       class="reset-btn">Reset</a>
                </div>

            <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
</form>

            <div class="slots-table-wrapper">

                <table class="slots-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="slotsTable">

                        @forelse($timeSlots as $slot)

                            @php
                                $start = \Carbon\Carbon::parse($slot->start_at);
                                $end = \Carbon\Carbon::parse($slot->end_at);
                            @endphp

                            <tr>
                                <td data-label="Date">
                                    {{ $start->format('d/m/Y') }}
                                </td>

                                <td data-label="Start Time">
                                    {{ $start->format('h:i A') }}
                                </td>

                                <td data-label="End Time">
                                    {{ $end->format('h:i A') }}

                                    @if(!$start->isSameDay($end))
                                        - {{ $end->format('d/m/Y') }}
                                    @endif
                                </td>

                                <td data-label="Capacity">
                                    {{ $slot->capacity }}
                                </td>

                                <td data-label="Status">
                                    <span class="slot-status status-{{ $slot->status }}">
                                        {{ ucfirst($slot->status) }}
                                    </span>
                                </td>

                                <td data-label="Actions" class="slot-actions">

                                    <button type="button"
                                            class="edit-btn"
                                            data-url="{{ route('admin.time-slots.update', $slot->id) }}"
                                            data-date="{{ $start->format('Y-m-d') }}"
                                            data-end-date="{{ $end->format('Y-m-d') }}"
                                            data-start="{{ $start->format('H:i') }}"
                                            data-end="{{ $end->format('H:i') }}"
                                            data-capacity="{{ $slot->capacity }}"
                                            data-status="{{ $slot->status }}">
                                        Edit
                                    </button>

                                    <form method="POST"
                                          class="delete-slot-form"
                                          action="{{ route('admin.time-slots.destroy', $slot->id) }}">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6">No time slots found.</td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <x-pagination.admin :paginator="$timeSlots" />

        </div>

    </div>

</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/time-slots.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/time-slots.js') }}" defer></script>
@endpush