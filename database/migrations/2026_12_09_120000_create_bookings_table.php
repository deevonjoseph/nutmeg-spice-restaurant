<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table reservations made through the public booking form.
 *
 * A booking is deliberately not keyed to `users`: the booking page is open to
 * anyone, with or without an account, so the booking carries the guest's own
 * name, email and phone. The date and time are kept as plain `date` and
 * `HH:MM` strings rather than a single timestamp, so "7:00 PM on the 12th"
 * means exactly that in the restaurant's own time zone, with no hidden
 * conversion. status is pending, confirmed or cancelled; a cancelled booking
 * frees its seats again.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 40);
            $table->date('booking_date');
            $table->string('booking_time', 5);
            $table->unsignedSmallInteger('party_size');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamps();

            // The availability check counts the seats already taken at a given
            // date and time, so that pair is the column worth indexing.
            $table->index(['booking_date', 'booking_time']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
