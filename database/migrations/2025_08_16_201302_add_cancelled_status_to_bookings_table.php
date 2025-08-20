<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Modifier l'enum pour inclure 'cancelled'
            $table->enum('payment_status', ['pending', 'paid', 'cancelled'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Revenir à l'ancien enum
            $table->enum('payment_status', ['pending', 'paid'])->default('pending')->change();
        });
    }
};
