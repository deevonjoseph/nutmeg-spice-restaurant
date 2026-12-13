<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Whether a contact message has been answered.
 *
 * The inbox already tracks "read"; staff also need to know which notes still
 * wait for a reply, so a message carries a second, independent flag. It is
 * never set by the contact form itself — only by a person in the console.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->boolean('is_replied')->default(false)->after('is_read');
        });
    }

    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn('is_replied');
        });
    }
};
