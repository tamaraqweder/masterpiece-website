<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $date = $request->input('date');
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $query = Payment::with('booking.user');

        // Search
        if ($search) {
            $query->whereHas('booking', function ($q) use ($search) {
                $q->where('booking_number', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Status Filter
        if (in_array($status, ['pending', 'paid', 'failed', 'cancelled'])) {
            $query->where('status', $status);
        }

        // Date Filter
        if ($date) {
            $query->whereDate('created_at', $date);
        }

        // Sorting and Pagination
        $payments = $query->orderBy('created_at', $sortDirection)
            ->orderBy('id', $sortDirection)
            ->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)
            ->withQueryString();

        // Statistics
        $totalPayments = Payment::count();

        $totalRevenue = Payment::where('status', 'paid')
            ->where('currency', 'JOD')
            ->sum('amount');

        $pendingPayments = Payment::where('status', 'pending')->count();

        $failedPayments = Payment::where('status', 'failed')->count();

        return view('admin.payments.index', compact(
            'payments',
            'search',
            'status',
            'date',
            'sortDirection',
            'totalPayments',
            'totalRevenue',
            'pendingPayments',
            'failedPayments'
        ));
    }

    public function show($id)
    {
        $payment = Payment::with('booking.user')
            ->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }
}