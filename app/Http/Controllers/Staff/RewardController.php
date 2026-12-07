<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ChildPassport;
use App\Models\ChildReward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    // 1. Display Page

    public function index()
    {
        return view('staff.rewards.index');
    }


    // 2. Search

    public function search(Request $request)
    {
        $request->validate([
            'search' => 'required|string|max:255',
        ]);

        $search = $request->input('search');

        $children = ChildPassport::with([
            'parent',
            'childRewards.reward'
        ])

        ->where(function ($query) use ($search) {

            $query->where('name', 'like', "%{$search}%")

                ->orWhereHas('parent', function ($parent) use ($search) {

                    $parent->where('name', 'like', "%{$search}%");

                });

        })

        ->orderBy('name')
        ->paginate(5)
        ->withQueryString();

        return view('staff.rewards.index', compact(
            'children',
            'search'
        ));
    }


    // 3. Redeem Physical Reward

    public function markAsReceived(Request $request, $id)
    {
        $request->validate([
            'search' => 'required|string|max:255',
        ]);

        $childReward = ChildReward::findOrFail($id);

        $updated = ChildReward::where('id', $childReward->id)

            ->where('status', 'earned')

            ->whereHas('childPassport')

            ->whereHas('reward', function ($query) {

                $query->where('reward_type', 'physical');

            })

            ->update([
                'status' => 'received',
            ]);


        if (!$updated) {

            return redirect()->route('staff.rewards.search', [
                'search' => $request->search,
            ])->withErrors([
                'reward' => 'This reward cannot be redeemed.',
            ]);
        }


        return redirect()->route('staff.rewards.search', [
            'search' => $request->search,
        ])->with(
            'success',
            'Reward redeemed successfully.'
        );
    }
}