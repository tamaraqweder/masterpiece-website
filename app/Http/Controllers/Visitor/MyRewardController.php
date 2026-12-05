<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\ChildPassport;
use App\Models\ChildReward;
use App\Models\Reward;
use Illuminate\Support\Facades\Auth;

class MyRewardController extends Controller
{
    public function index()
    {
        $passports = ChildPassport::where('parent_id', Auth::id())
            ->with('childRewards.reward')
            ->get();

        $passportIds = $passports->pluck('id');

        // Rewards
        $childRewards = ChildReward::whereIn(
            'child_passport_id',
            $passportIds
        )
            ->with(['reward', 'childPassport'])
            ->latest()
            ->paginate(5);

        // Statistics
        $totalPoints = $passports->sum('total_points');

        $totalRewards = ChildReward::whereIn(
            'child_passport_id',
            $passportIds
        )->count();

        $earnedRewards = ChildReward::whereIn(
            'child_passport_id',
            $passportIds
        )->where('status', 'earned')->count();

        $receivedRewards = ChildReward::whereIn(
            'child_passport_id',
            $passportIds
        )->where('status', 'received')->count();

        // Next Reward for each child
        foreach ($passports as $passport) {

            $nextReward = Reward::where('is_active', true)
                ->where('required_points', '>', $passport->total_points)
                ->whereNotIn(
                    'id',
                    $passport->childRewards->pluck('reward_id')
                )
                ->orderBy('required_points')
                ->first();

            $passport->next_reward = $nextReward;

            $passport->remaining_points = $nextReward
                ? $nextReward->required_points - $passport->total_points
                : 0;
        }

        return view('visitor.rewards.index', compact(
            'passports',
            'childRewards',
            'totalPoints',
            'totalRewards',
            'earnedRewards',
            'receivedRewards'
        ));
    }
}