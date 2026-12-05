<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\TimeSlot;
use App\Models\ChildPassport;
use App\Models\ChildReward;
use App\Models\Notification;
use App\Models\Campaign;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Current Visitor

        $user = Auth::user();


        // 2. Booking Statistics

        $totalBookings = Booking::where('user_id', $user->id)
            ->count();

        $confirmedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->count();

        $completedBookings = Booking::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $cancelledBookings = Booking::where('user_id', $user->id)
            ->where('status', 'cancelled')
            ->count();


        // 3. Next Upcoming Booking

        $upcomingBooking = Booking::join(
                'time_slots',
                'bookings.time_slot_id',
                '=',
                'time_slots.id'
            )
            ->where('bookings.user_id', $user->id)
            ->where('bookings.status', 'confirmed')
            ->whereNull('time_slots.deleted_at')
            ->where('time_slots.start_at', '>=', now())
            ->select(
                'bookings.*',
                'time_slots.start_at',
                'time_slots.end_at'
            )
            ->orderBy('time_slots.start_at', 'asc')
            ->first();


        // 4. Available Time Slots

        $availableSlots = TimeSlot::where('status', 'available')
            ->where('start_at', '>=', now()->addMinutes(45))
            ->orderBy('start_at', 'asc')
            ->get();

        foreach ($availableSlots as $slot) {

            $bookedVisitors = Booking::where('time_slot_id', $slot->id)
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                    'waiting',
                    'inside',
                    'completed'
                ])
                ->sum('visitor_count');

            $slot->remaining_capacity = max(
                0,
                $slot->capacity - $bookedVisitors
            );
        }

        $availableSlots = $availableSlots
            ->where('remaining_capacity', '>', 0)
            ->take(5)
            ->values();


        // 5. Child Passports

        $childPassports = ChildPassport::where('parent_id', $user->id)
            ->latest()
            ->get();

        $totalChildren = $childPassports->count();

        $totalPoints = $childPassports->sum('total_points');


        // 6. Child Rewards

        $childIds = $childPassports->pluck('id');

        $totalRewards = ChildReward::whereIn(
                'child_passport_id',
                $childIds
            )
            ->count();

        $earnedRewards = ChildReward::whereIn(
                'child_passport_id',
                $childIds
            )
            ->where('status', 'earned')
            ->count();

        $receivedRewards = ChildReward::whereIn(
                'child_passport_id',
                $childIds
            )
            ->where('status', 'received')
            ->count();


        // 7. Notifications

        $unreadNotifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();


        // 8. Active Campaigns

        $activeCampaigns = Campaign::where('status', 'active')
            ->whereNull('deleted_at')
            ->whereNotNull('poster_image')
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->latest()
            ->take(3)
            ->get();


        // 9. Return Visitor Home

        return view('visitor.home', compact(
            'user',
            'totalBookings',
            'confirmedBookings',
            'completedBookings',
            'cancelledBookings',
            'upcomingBooking',
            'availableSlots',
            'childPassports',
            'totalChildren',
            'totalPoints',
            'totalRewards',
            'earnedRewards',
            'receivedRewards',
            'unreadNotifications',
            'recentNotifications',
            'activeCampaigns'
        ));
    }
}