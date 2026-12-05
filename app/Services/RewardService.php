<?php

namespace App\Services;

use App\Models\ChildPassport;
use App\Models\ChildReward;
use App\Models\Reward;

class RewardService
{
    public function checkRewards(ChildPassport $passport): void
    {
        $rewards = Reward::where('is_active', true)
            ->where('required_points', '<=', $passport->total_points)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        foreach ($rewards as $reward) {

            $exists = ChildReward::withTrashed()
                ->where('child_passport_id', $passport->id)
                ->where('reward_id', $reward->id)
                ->exists();

            if ($exists) {
                continue;
            }

            if (
                $reward->reward_type === 'physical'
                && $reward->quantity !== null
                && $reward->quantity <= 0
            ) {
                continue;
            }

            ChildReward::create([
                'child_passport_id' => $passport->id,
                'reward_id' => $reward->id,
                'earned_points' => $passport->total_points,
                'status' => 'earned',
            ]);

            if (
                $reward->reward_type === 'physical'
                && $reward->quantity !== null
            ) {
                $reward->decrement('quantity');
            }

            // Send Reward Notification

            app(NotificationService::class)->send(
                $passport->parent_id,
                'Reward Earned',
                $passport->name . ' has earned a new reward: '
                . $reward->name,
                'reward'
            );
        }

        $highestLevel = $passport->childRewards()
            ->join(
                'rewards',
                'child_rewards.reward_id',
                '=',
                'rewards.id'
            )
            ->max('rewards.level');

        $passport->update([
            'current_level' => max(
                $passport->current_level,
                $highestLevel ?? 1
            ),
        ]);
    }
}