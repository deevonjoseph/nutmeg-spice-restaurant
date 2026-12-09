<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The short code a guest shows when they arrive.
 *
 * The reservation was already identifiable by its row id, but an id is not
 * something a person can read out at the door. Every booking now carries a
 * six-digit reference: unique, easy to say aloud, and what the staff board
 * searches on. The column is added nullable and backfilled first, then made
 * unique, so the migration is safe on a table that already holds bookings.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('reference', 6)->nullable()->after('id');
        });

        // Give every existing reservation a code. Nothing is in the table in a
        // fresh install, but the live site may already hold bookings.
        $used = [];

        foreach (DB::table('bookings')->orderBy('id')->pluck('id') as $id) {
            do {
                $code = (string) random_int(100000, 999999);
            } while (isset($used[$code]));

            $used[$code] = true;

            DB::table('bookings')->where('id', $id)->update(['reference' => $code]);
        }

        Schema::table('bookings', function (Blueprint $table) {
            $table->unique('reference');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->dropColumn('reference');
        });
    }
};
