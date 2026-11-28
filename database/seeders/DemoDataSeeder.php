<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local')) {
            $this->command->warn('Demo data is for local development only.');
            return;
        }

        if (DB::table('users')->where('email', 'visitor1@demo.example')->exists()) {
            $this->command->warn('Demo data already exists.');
            return;
        }

        DB::transaction(function () {

            $now = now();
            $password = Hash::make(Str::random(32));

            $names = [
                'Ahmad Khaled',
                'Sara Mohammad',
                'Omar Ali',
                'Lina Hassan',
                'Yousef Ahmad',
                'Mariam Saleh',
                'Khaled Ibrahim',
                'Nour Abdullah',
                'Hamza Omar',
                'Rana Mahmoud',
                'Laith Samir',
                'Hala Nasser',
                'Zaid Hussein',
                'Dana Fadi',
                'Adam Kareem',
                'Farah Jamal',
                'Malek Sami',
                'Leen Tareq',
                'Anas Yazan',
                'Salma Adel',
                'Hussein Amjad',
                'Aya Wael',
                'Sami Nabil',
                'Reem Ashraf',
                'Fadi Bilal',
                'Jana Osama',
                'Tareq Hani',
                'Razan Amin',
                'Ali Zaid',
                'Yara Emad'
            ];

            $visitorIds = [];

            // Visitors

            foreach ($names as $index => $name) {

                $createdAt = $now->copy()->subDays(rand(0, 12));

                $visitorIds[] = DB::table('users')->insertGetId([
                    'name' => $name,
                    'email' => 'visitor' . ($index + 1) . '@demo.example',
                    'password' => $password,
                    'phone' => null,
                    'role' => 'visitor',
                    'status' => 'active',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);
            }

            // Staff

            for ($i = 1; $i <= 5; $i++) {

                DB::table('users')->insert([
                    'name' => 'Museum Staff ' . $i,
                    'email' => 'staff' . $i . '@demo.example',
                    'password' => $password,
                    'role' => 'staff',
                    'status' => $i <= 4 ? 'pending' : 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Ticket Types

            $tickets = [];

            foreach ([
                ['Demo Adult Ticket', 3],
                ['Demo Child Ticket', 3],
                ['Demo Group Ticket', 2.5]
            ] as [$name, $price]) {

                $id = DB::table('ticket_types')->insertGetId([
                    'name' => $name,
                    'description' => 'Demo museum admission ticket',
                    'price' => $price,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $tickets[] = [
                    'id' => $id,
                    'price' => $price,
                ];
            }

            // Time Slots

            $slots = [];

            for ($day = -7; $day <= 7; $day++) {

                $start = $now->copy()
                    ->addDays($day)
                    ->setTime(10, 0);

                if ($day === 0) {
                    $start = $now->copy()->subMinutes(30);
                }

                $end = $start->copy()->addHours(2);

                $id = DB::table('time_slots')->insertGetId([
                    'start_at' => $start,
                    'end_at' => $end,
                    'capacity' => 100,
                    'status' => $day < 0 ? 'closed' : 'available',
                    'created_at' => $now->copy()->subDays(14),
                    'updated_at' => $now,
                ]);

                $slots[$day] = [
                    'id' => $id,
                    'start' => $start,
                    'end' => $end,
                ];
            }

            // Booking Statuses

            $statuses = array_merge(
                array_fill(0, 18, 'completed'),
                array_fill(0, 12, 'confirmed'),
                array_fill(0, 6, 'waiting'),
                array_fill(0, 8, 'inside'),
                array_fill(0, 4, 'cancelled'),
                array_fill(0, 2, 'absent')
            );

            $completedBookings = [];

            foreach ($statuses as $index => $status) {

                $day = match ($status) {
                    'completed', 'absent' => rand(-7, -1),
                    'waiting', 'inside' => 0,
                    'confirmed' => rand(1, 7),
                    default => rand(-7, 7),
                };

                $slot = $slots[$day];

                $userId = $visitorIds[array_rand($visitorIds)];

                $ticket = $tickets[array_rand($tickets)];

                $quantity = rand(2, 5);

                $total = $quantity * $ticket['price'];

                $createdAt = $now->copy()->subDays(rand(8, 13));

                $bookingId = DB::table('bookings')->insertGetId([
                    'user_id' => $userId,
                    'time_slot_id' => $slot['id'],
                    'campaign_id' => null,
                    'booking_number' => 'DEMO-' . Str::upper(Str::random(10)),
                    'qr_code_token' => Str::uuid()->toString(),
                    'visitor_count' => $quantity,
                    'total_price' => $total,
                    'status' => $status,

                    'check_in_time' => in_array($status, [
                        'waiting', 'inside', 'completed'
                    ]) ? $slot['start']->copy()->subMinutes(10) : null,

                    'entry_time' => in_array($status, [
                        'inside', 'completed'
                    ]) ? $slot['start']->copy() : null,

                    'completion_time' => $status === 'completed'
                        ? $slot['end']->copy() : null,

                    'cancellation_time' => $status === 'cancelled'
                        ? $createdAt->copy()->addHour() : null,

                    'created_at' => $createdAt,
                    'updated_at' => $now,
                ]);

                // Booking Tickets

                DB::table('booking_tickets')->insert([
                    'booking_id' => $bookingId,
                    'ticket_type_id' => $ticket['id'],
                    'quantity' => $quantity,
                    'unit_price' => $ticket['price'],
                    'subtotal' => $total,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                // Payments

                DB::table('payments')->insert([
                    'booking_id' => $bookingId,
                    'stripe_payment_intent_id' => null,
                    'amount' => $total,
                    'currency' => 'JOD',
                    'status' => $status === 'cancelled'
                        ? 'cancelled' : 'paid',
                    'paid_at' => $status === 'cancelled'
                        ? null : $createdAt,
                    'created_at' => $createdAt,
                    'updated_at' => $now,
                ]);

                if ($status === 'completed') {

                    $completedBookings[] = [
                        'id' => $bookingId,
                        'user_id' => $userId,
                        'date' => $slot['end']->copy()->addMinutes(30),
                    ];
                }
            }

            // Reviews

            $comments = [
                'Wonderful experience for the whole family!',
                'The children really enjoyed the museum.',
                'Easy booking and friendly staff.',
                'Great educational activities.',
                'We will definitely visit again.',
                'Very organized and enjoyable visit.',
            ];

            $adminId = DB::table('users')
                ->where('role', 'admin')
                ->whereNull('deleted_at')
                ->value('id');

            foreach ($completedBookings as $index => $booking) {

                $approved = $index >= 8 && $adminId !== null;

                DB::table('reviews')->insert([
                    'user_id' => $booking['user_id'],
                    'booking_id' => $booking['id'],
                    'rating' => rand(3, 5),
                    'review_comment' => $comments[array_rand($comments)],
                    'approval_status' => $approved ? 'approved' : 'pending',
                    'admin_id' => $approved ? $adminId : null,
                    'review_date' => $booking['date'],
                    'created_at' => $booking['date'],
                    'updated_at' => $now,
                ]);
            }
        });

        $this->command->info('Demo data created successfully!');
    }
}