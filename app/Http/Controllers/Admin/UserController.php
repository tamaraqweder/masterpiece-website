<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');

        $sortBy = $request->input('sortBy', 'created_at');
        $sortDirection = $request->input('sortDirection', 'desc');

        if (!in_array($sortBy, ['name', 'created_at'])) {
            $sortBy = 'created_at';
        }

        if (!in_array($sortDirection, ['asc', 'desc'])) {
            $sortDirection = 'desc';
        }

        $users = User::whereIn('role', ['visitor', 'staff']);

        if ($search) {
            $users->where('name', 'like', '%' . $search . '%');
        }

        if (in_array($role, ['visitor', 'staff'])) {
            $users->where('role', $role);
        }

        if (in_array($status, ['pending', 'active', 'rejected', 'inactive'])) {
            $users->where('status', $status);
        }

        $users = $users
            ->orderBy($sortBy, $sortDirection)
            ->orderBy('id', 'desc')
            ->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)
            ->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'search',
            'role',
            'status',
            'sortBy',
            'sortDirection'
        ));
    }

    public function show($id)
    {
        $user = User::whereIn('role', ['visitor', 'staff'])
            ->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function destroy($id)
    {
        $user = User::whereIn('role', ['visitor', 'staff'])
            ->findOrFail($id);

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }
}