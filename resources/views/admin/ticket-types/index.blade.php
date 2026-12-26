@extends('layouts.dashboard')

@section('title', 'Ticket Types')

@section('content')

<div class="tickets-page">

    {{-- Success Message --}}

    @if(session('success'))
    <div data-cmj-popup="success" hidden>
        {{ session('success') }}
    </div>
@endif

    {{-- Error Message --}}

    @if(session('error'))
    <div data-cmj-popup="error" hidden>
        {{ session('error') }}
    </div>
@endif

    {{-- Validation Errors --}}

@if($errors->any())
    <div class="ticket-validation-errors" data-cmj-popup="error" hidden>
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif


    {{-- Page Header --}}

    <div class="nx-page-header">
        <h1>Ticket Types</h1>
        <p>Manage museum ticket types and prices.</p>
    </div>


    {{-- Statistics --}}

    <div class="tickets-stats">

        <div class="tickets-stat-card stat-total">
            <p>Total Ticket Types</p>
            <h2>{{ $totalTickets }}</h2>
        </div>

        <div class="tickets-stat-card stat-active">
            <p>Active Tickets</p>
            <h2>{{ $activeTickets }}</h2>
        </div>

        <div class="tickets-stat-card stat-inactive">
            <p>Inactive Tickets</p>
            <h2>{{ $inactiveTickets }}</h2>
        </div>

    </div>


    {{-- Main Panel --}}

    <div class="tickets-panel">

        <div class="tickets-panel-header">

            <div>
                <h3>All Ticket Types</h3>
                <p>View and manage available ticket types.</p>
            </div>

            <button type="button"
                    class="ticket-add-btn"
                    id="addTicketBtn">
                Add Ticket Type
            </button>

        </div>


        {{-- Filters --}}

        <form method="GET"
              action="{{ route('admin.ticket-types.index') }}"
              class="tickets-filters auto-filter-form">

            <div class="ticket-filter-group">

                <label>Search</label>

                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Search by name">

            </div>

            <div class="ticket-filter-group">

                <label>Status</label>

                <select name="status">

                    <option value="">All Statuses</option>

                    <option value="1" @selected($status === '1')>
                        Active
                    </option>

                    <option value="0" @selected($status === '0')>
                        Inactive
                    </option>

                </select>

            </div>

            <div class="ticket-filter-group">

                <label>Sort By</label>

                <select name="sortBy">

                    <option value="created_at"
                        @selected($sortBy === 'created_at')>
                        Created Date
                    </option>

                    <option value="name"
                        @selected($sortBy === 'name')>
                        Name
                    </option>

                    <option value="price"
                        @selected($sortBy === 'price')>
                        Price
                    </option>

                </select>

            </div>

            <div class="ticket-filter-group">

                <label>Direction</label>

                <select name="sortDirection">

                    <option value="desc"
                        @selected($sortDirection === 'desc')>
                        Descending
                    </option>

                    <option value="asc"
                        @selected($sortDirection === 'asc')>
                        Ascending
                    </option>

                </select>

            </div>

            

            <a href="{{ route('admin.ticket-types.index') }}"
               class="ticket-reset-btn mvc-translate">
                Reset
            </a>

        <input type="hidden" name="per_page" value="{{ request('per_page', 5) }}">
</form>


        {{-- Table --}}

        <div class="tickets-table-wrapper">

            <table class="tickets-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        
                        <th>Price</th>
                        <th>Status</th>
                        
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($ticketTypes as $ticket)

                        <tr>

                            <td>
                                <strong class="mvc-translate">
                                    {{ $ticket->name }}
                                </strong>
                            </td>

                            

                            <td class="ticket-price mvc-price">
                                {{ number_format($ticket->price, 3) }} JOD
                            </td>

                            <td>
                                <span class="ticket-status mvc-translate {{ $ticket->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $ticket->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            

                            <td>

                                <div class="ticket-actions">
    <a href="{{ route('admin.ticket-types.show', $ticket->id) }}"
       class="ticket-view-btn mp-eye" title="View" aria-label="View">
    <svg class="mp-eye-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
</a>

                                    {{-- Edit --}}

                                    <button type="button"
                                            class="ticket-edit-btn"
                                            data-url="{{ route('admin.ticket-types.update', $ticket->id) }}"
                                            data-id="{{ $ticket->id }}"
                                            data-name="{{ $ticket->name }}"
                                            data-description="{{ $ticket->description }}"
                                            data-price="{{ $ticket->price }}">
                                        Edit
                                    </button>


                                    {{-- Activate / Deactivate --}}

                                    <form method="POST"
                                          action="{{ route('admin.ticket-types.status', $ticket->id) }}"
                                          class="ticket-status-form">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="ticket-toggle-btn {{ $ticket->is_active ? 'deactivate-btn' : 'activate-btn' }}">@if($ticket->is_active)<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg>@else<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v10M6 5a9 9 0 1 0 12 0"/></svg>@endif 

                                            {{ $ticket->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>

                                    </form>


                                    {{-- Delete --}}

                                    <form method="POST"
                                          action="{{ route('admin.ticket-types.destroy', $ticket->id) }}"
                                          class="ticket-delete-form">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="ticket-delete-btn"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg> Delete</button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="tickets-empty">
                                No ticket types found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

       <x-pagination.admin :paginator="$ticketTypes" />

    </div>


    {{-- Add / Edit Modal --}}

    <dialog id="ticketModal" class="ticket-modal">

        <div class="ticket-modal-header">

            <h2 id="ticketModalTitle">
                Add Ticket Type
            </h2>

            <button type="button"
                    id="closeTicketModal"
                    class="ticket-close-btn"
                    aria-label="Close">
                &times;
            </button>

        </div>

        <form method="POST"
              id="ticketForm"
              action="{{ route('admin.ticket-types.store') }}"
              data-store-url="{{ route('admin.ticket-types.store') }}"
              data-old-edit-id="{{ old('edit_id') }}">

            @csrf

            <input type="hidden"
                   name="_method"
                   id="ticketFormMethod"
                   value="PUT"
                   disabled>

            <input type="hidden"
                   name="edit_id"
                   id="ticketEditId"
                   value="{{ old('edit_id') }}">

            <div class="ticket-form-group">

                <label for="ticketName">Name</label>

                <input type="text"
                       id="ticketName"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Enter ticket name"
                       maxlength="255"
                       required>

            </div>

            <div class="ticket-form-group">

                <label for="ticketDescription">Description</label>

                <textarea id="ticketDescription"
                          name="description"
                          rows="3"
                          placeholder="Enter ticket description">{{ old('description') }}</textarea>

            </div>

            <div class="ticket-form-group">

                <label for="ticketPrice">Price (JOD)</label>

                <input type="number"
                       id="ticketPrice"
                       name="price"
                       value="{{ old('price') }}"
                       min="0"
                       max="9999999.999"
                       step="0.001"
                       placeholder="0.000"
                       required>

            </div>

            <div class="ticket-modal-actions">

                <button type="button"
                        id="cancelTicketModal"
                        class="ticket-cancel-btn">
                    Cancel
                </button>

                <button type="submit"
                        id="ticketSubmitBtn"
                        class="ticket-save-btn">
                    Save
                </button>

            </div>

        </form>

    </dialog>

</div>

@endsection


@push('styles')

    <link rel="stylesheet"
          href="{{ asset('css/admin/ticket-types.css') }}">

@endpush


@push('scripts')

    <script src="{{ asset('js/admin/ticket-types.js') }}"></script>

@endpush