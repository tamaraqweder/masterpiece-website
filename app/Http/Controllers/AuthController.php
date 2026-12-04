<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Show Login Page

    public function showLogin()
    {
        return view('auth.public-login');
    }


    // Login

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => ['visitor', 'staff'],
            'status' => 'active',
        ])) {
            return back()->withErrors([
                'email' => 'Invalid credentials or inactive account.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'visitor') {
            return redirect()->route('visitor.home');
        }

        return redirect()->route('staff.dashboard');
    }


    // Show Register Page

    public function showRegister()
    {
        return view('auth.register');
    }


    // Register

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:visitor,staff',
        ]);

        if ($validated['role'] === 'visitor') {
            $status = 'active';
        } else {
            $status = 'pending';
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => $validated['role'],
            'status' => $status,
        ]);

        if ($validated['role'] === 'staff') {
            return redirect()->route('login')
                ->with('success', 'Registration successful. Please wait for admin approval.');
        }

        return redirect()->route('login')
            ->with('success', 'Registration successful. You can now log in.');
    }


    // Logout

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}