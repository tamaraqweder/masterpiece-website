<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->enum('status', [
                'pending',
                'confirmed',
                'waiting',
                'inside',
                'completed',
                'cancelled',
                'absent'
            ])->default('pending')->change();

            $table->dateTime('payment_expires_at')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('bookings')
            ->where('status', 'pending')
            ->update(['status' => 'cancelled']);

        Schema::table('bookings', function (Blueprint $table) {

            $table->enum('status', [
                'confirmed',
                'waiting',
                'inside',
                'completed',
                'cancelled',
                'absent'
            ])->default('confirmed')->change();

            $table->dropColumn('payment_expires_at');
        });
    }
};