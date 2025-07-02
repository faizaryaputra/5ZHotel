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
    $table->foreignId('guest_id')->constrained()->onDelete('cascade');
    $table->foreignId('room_id')->constrained()->onDelete('cascade');
    $table->date('check_in_date');
    $table->date('check_out_date');
    $table->string('booking_code')->unique();
    $table->enum('status', ['booked', 'checked_in', 'cancelled']);
    $table->enum('payment_status', ['unpaid', 'paid', 'pending'])->default('unpaid'); // <--- tambahkan di sini
    $table->foreignId('payment_method_id')->nullable()->constrained()->onDelete('set null');
    $table->timestamps();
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
