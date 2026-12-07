<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ChildPassport;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    // 1. Display Reward Redemption Page

    public function index()
    {
        return view('staff.rewards.index');
    }


    // 2. Search for Child or Parent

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
}