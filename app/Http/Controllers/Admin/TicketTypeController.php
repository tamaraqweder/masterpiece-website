<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TicketType;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $sortBy = $request->input('sortBy', 'created_at');
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortBy, ['name', 'price', 'created_at'])) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = TicketType::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($status === '1' || $status === '0') {
            $query->where('is_active', $status);
        }

        $ticketTypes = $query
            ->orderBy($sortBy, $sortDirection)
            ->orderBy('id', $sortDirection)
            ->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)
            ->withQueryString();

        // Statistics

        $totalTickets = TicketType::count();

        $activeTickets = TicketType::where('is_active', true)->count();

        $inactiveTickets = TicketType::where('is_active', false)->count();

        return view('admin.ticket-types.index', compact(
            'ticketTypes',
            'search',
            'status',
            'sortBy',
            'sortDirection',
            'totalTickets',
            'activeTickets',
            'inactiveTickets'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999.999|decimal:0,3',
        ]);

        $validated['is_active'] = true;

        TicketType::create($validated);

        return back()->with(
            'success',
            'Ticket type added successfully'
        );
    }


    public function update(Request $request, $id)
    {
        $ticket = TicketType::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0|max:9999999.999|decimal:0,3',
        ]);

        $ticket->update($validated);

        return back()->with(
            'success',
            'Ticket type updated successfully'
        );
    }


    public function toggleStatus($id)
    {
        $ticket = TicketType::findOrFail($id);

        $ticket->update([
            'is_active' => !$ticket->is_active,
        ]);

        return back()->with(
            'success',
            'Ticket status updated successfully'
        );
    }


    public function destroy($id)
    {
        $ticket = TicketType::findOrFail($id);

        if ($ticket->bookingTickets()->withTrashed()->exists()) {

            return back()->with(
                'error',
                'Cannot delete a ticket type linked to bookings'
            );
        }

        $ticket->delete();

        return back()->with(
            'success',
            'Ticket type deleted successfully'
        );
    }

    public function show($id)
    {
        $ticket = \App\Models\TicketType::findOrFail($id);

        return view('admin.ticket-types.show', compact('ticket'));
    }
}