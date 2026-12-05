<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // 1. Display Profile

    public function index()
    {
        $user = Auth::user();

        return view('visitor.profile.index', compact('user'));
    }


    // 2. Update Personal Information

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],

            'phone' => 'nullable|string|max:255',
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->fill($validated);
        $user->save();

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }


    // 3. Update Password

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        $user->update([
            'password' => $validated['password'],
        ]);

        return back()->with(
            'success',
            'Password updated successfully.'
        );
    }
}