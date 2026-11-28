@extends('layouts.dashboard')

@section('title', 'Ticket Types')

@section('content')

<div class="tickets-page">

    {{-- Success Message --}}

    @if(session('success'))
        <div class="mvc-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}

    @if(session('error'))
        <div class="mvc-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}

@if($errors->any())
    <div class="mvc-error ticket-validation-errors">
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
              class="tickets-filters">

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

            <button type="submit" class="ticket-filter-btn">
                Apply
            </button>

            <a href="{{ route('admin.ticket-types.index') }}"
               class="ticket-reset-btn mvc-translate">
                Reset
            </a>

        </form>


        {{-- Table --}}

        <div class="tickets-table-wrapper">

            <table class="tickets-table">

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Created At</th>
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

                            <td class="ticket-description mvc-translate">
                                {{ $ticket->description ?? '-' }}
                            </td>

                            <td class="ticket-price mvc-price">
                                {{ number_format($ticket->price, 3) }} JOD
                            </td>

                            <td>
                                <span class="ticket-status mvc-translate {{ $ticket->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $ticket->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="mvc-translate">
                                {{ $ticket->created_at->format('Y-m-d') }}
                            </td>

                            <td>

                                <div class="ticket-actions">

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
                                                class="ticket-toggle-btn {{ $ticket->is_active ? 'deactivate-btn' : 'activate-btn' }}">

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
                                                class="ticket-delete-btn">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="tickets-empty">
                                No ticket types found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}

       @if($ticketTypes->hasPages())

    <div class="tickets-pagination">

        <p class="tickets-pagination-info">
            Showing {{ $ticketTypes->firstItem() }}
            to {{ $ticketTypes->lastItem() }}
            of {{ $ticketTypes->total() }} results
        </p>

        <div class="tickets-pagination-links">

            {{-- Previous --}}

            @if($ticketTypes->onFirstPage())

                <span class="pagination-disabled">
                    Previous
                </span>

            @else

                <a href="{{ $ticketTypes->previousPageUrl() }}">
                    Previous
                </a>

            @endif


            {{-- Page Numbers --}}

            @for($page = max(1, $ticketTypes->currentPage() - 2);
                 $page <= min($ticketTypes->lastPage(), $ticketTypes->currentPage() + 2);
                 $page++)

                @if($page == $ticketTypes->currentPage())

                    <span class="pagination-active">
                        {{ $page }}
                    </span>

                @else

                    <a href="{{ $ticketTypes->url($page) }}">
                        {{ $page }}
                    </a>

                @endif

            @endfor


            {{-- Next --}}

            @if($ticketTypes->hasMorePages())

                <a href="{{ $ticketTypes->nextPageUrl() }}">
                    Next
                </a>

            @else

                <span class="pagination-disabled">
                    Next
                </span>

            @endif

        </div>

    </div>

@endif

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