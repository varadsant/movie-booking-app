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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->foreignId('show_id')->constrained()->cascadeOnDelete();

            $table->foreignId('seat_id')->constrained()->cascadeOnDelete();

            $table->enum('status', ['booked', 'cancelled'])->default('booked');

            $table->timestamps();

            $table->unique(['show_id', 'seat_id']);
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
