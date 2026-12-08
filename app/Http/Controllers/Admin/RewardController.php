<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::orderBy('level')->paginate(in_array(request()->integer("per_page", 5), [5, 10, 25, 50], true) ? request()->integer("per_page", 5) : 5)->withQueryString();

        $totalRewards = Reward::count();

        $activeRewards = Reward::where('is_active', true)->count();

        $inactiveRewards = Reward::where('is_active', false)->count();

        return view('admin.rewards.index', compact(
            'rewards',
            'totalRewards',
            'activeRewards',
            'inactiveRewards'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|integer|min:1|unique:rewards,level',
            'required_points' => 'required|integer|min:1',
            'reward_type' => 'required|in:digital,physical',
            'quantity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('rewards', 'public');
        }

        Reward::create($validated);

        return back()->with('success', 'Reward added successfully.');
    }

    public function update(Request $request, $id)
    {
        $reward = Reward::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|integer|min:1|unique:rewards,level,' . $id,
            'required_points' => 'required|integer|min:1',
            'reward_type' => 'required|in:digital,physical',
            'quantity' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('rewards', 'public');
        } else {
            unset($validated['image']);
        }

        $reward->update($validated);

        return back()->with('success', 'Reward updated successfully.');
    }

    public function changeStatus($id)
    {
        $reward = Reward::findOrFail($id);

        $reward->is_active = !$reward->is_active;

        $reward->save();

        return back()->with('success', 'Reward status updated successfully.');
    }

    public function destroy($id)
    {
        $reward = Reward::findOrFail($id);

        if ($reward->childRewards()->withTrashed()->exists()) {
            return back()->with(
                'error',
                'This reward cannot be deleted because it has already been earned.'
            );
        }

        $reward->delete();

        return back()->with('success', 'Reward deleted successfully.');
    }

    public function show($id)
    {
        $reward = Reward::findOrFail($id);

        return view('admin.rewards.show', compact('reward'));
    }
}