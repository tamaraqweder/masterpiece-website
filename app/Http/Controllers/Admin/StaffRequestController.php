<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class StaffRequestController extends Controller
{
 public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');
    $sortDirection = $request->input('sortDirection', 'desc');

    if (!in_array($sortDirection, ['asc', 'desc'])) {
        $sortDirection = 'desc';
    }

    $query = User::where('role', 'staff');

    // Search
    if ($search) {
        $query->where('name', 'like', '%' . $search . '%');
    }

    // Filter
    if (in_array($status, ['pending', 'active', 'rejected', 'inactive'])) {
        $query->where('status', $status);
    }

    // Sort and Pagination
    $staff = $query->orderBy('created_at', $sortDirection)
        ->orderBy('id', $sortDirection)
        ->paginate(in_array($request->integer("per_page", 5), [5, 10, 25, 50], true) ? $request->integer("per_page", 5) : 5)
        ->withQueryString();

        $totalStaff = User::where('role', 'staff')->count();

$pendingStaff = User::where('role', 'staff')
    ->where('status', 'pending')->count();

$approvedStaff = User::where('role', 'staff')
    ->where('status', 'active')->count();

$rejectedStaff = User::where('role', 'staff')
    ->where('status', 'rejected')->count();

return view('admin.staff-requests.index', compact(
    'staff',
    'search',
    'status',
    'sortDirection',
    'totalStaff',
    'pendingStaff',
    'approvedStaff',
    'rejectedStaff'
));
}

public function show($id)
{
    $staff = User::where('role', 'staff')
        ->findOrFail($id);

    return view('admin.staff-requests.show', compact('staff'));
}

public function approve($id)
{
    $staff = User::where('role', 'staff')
        ->where('status', 'pending')
        ->findOrFail($id);

    $staff->update([
        'status' => 'active'
    ]);

    return back()->with('success', 'Staff approved successfully');
}

public function reject($id)
{
    $staff = User::where('role', 'staff')
        ->where('status', 'pending')
        ->findOrFail($id);

    $staff->update([
        'status' => 'rejected'
    ]);

    return back()->with('success', 'Staff rejected successfully');
}
}
