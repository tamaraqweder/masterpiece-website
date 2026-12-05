<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\ChildPassport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PassportController extends Controller
{
    // 1. Display Child Passports

    public function index()
    {
        $passports = ChildPassport::where('parent_id', Auth::id())
            ->withCount(['aiChallenges', 'childRewards'])
            ->latest()
            ->paginate(5);

        return view('visitor.passports.index', compact('passports'));
    }


    // 2. Create Child Passport

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
        ]);

        ChildPassport::create([
            'parent_id' => Auth::id(),
            'name' => $validated['name'],
            'age' => $validated['age'],
            'total_points' => 0,
            'current_level' => 1,
        ]);

        return redirect()
            ->route('visitor.passports.index')
            ->with('success', 'Passport created successfully.');
    }


    // 3. Display Passport Details

    public function show($id)
    {
        $passport = ChildPassport::where('parent_id', Auth::id())
            ->with(['childRewards.reward'])
            ->findOrFail($id);

        $challenges = $passport->aiChallenges()
            ->latest()
            ->paginate(5);

        return view('visitor.passports.show', compact(
            'passport',
            'challenges'
        ));
    }


    // 4. Update Child Passport

    public function update(Request $request, $id)
    {
        $passport = ChildPassport::where('parent_id', Auth::id())
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
        ]);

        $passport->update($validated);

        return redirect()
            ->route('visitor.passports.index')
            ->with('success', 'Passport updated successfully.');
    }


    // 5. Delete Child Passport

    public function destroy($id)
    {
        $passport = ChildPassport::where('parent_id', Auth::id())
            ->findOrFail($id);

        $passport->delete();

        return redirect()
            ->route('visitor.passports.index')
            ->with('success', 'Passport deleted successfully.');
    }
}