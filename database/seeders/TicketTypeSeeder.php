<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TicketType;
use Illuminate\Support\Facades\DB;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Deactivate demo tickets

            TicketType::where('name', 'like', 'Demo%')
                ->update(['is_active' => false]);

            // Official ticket types

            $tickets = [

                [
                    'name' => 'Resident Families',
                    'description' => 'Admission per person for families residing in Jordan.',
                    'price' => 3.500,
                    'is_active' => true,
                ],

                [
                    'name' => 'Non-Resident Families',
                    'description' => 'Admission per person for non-resident families.',
                    'price' => 5.000,
                    'is_active' => true,
                ],

                [
                    'name' => 'Children Under 1 Year',
                    'description' => 'Free admission for children under one year old.',
                    'price' => 0.000,
                    'is_active' => true,
                ],

                [
                    'name' => 'Organized Groups',
                    'description' => 'Admission per person for organized groups of 10 or more.',
                    'price' => 3.000,
                    'is_active' => true,
                ],

                [
                    'name' => 'Non-Member Private Schools',
                    'description' => 'Admission per person for non-member private schools.',
                    'price' => 3.000,
                    'is_active' => true,
                ],

                [
                    'name' => 'Museum Members',
                    'description' => 'Free admission for museum members.',
                    'price' => 0.000,
                    'is_active' => true,
                ],

                [
                    'name' => 'Member Schools',
                    'description' => 'Free admission according to the annual membership quota.',
                    'price' => 0.000,
                    'is_active' => true,
                ],

            ];

            foreach ($tickets as $ticket) {

                TicketType::firstOrCreate(
                    ['name' => $ticket['name']],
                    $ticket
                );

            }

        });
    }
}