<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every account belongs to one of two roles.
 *
 * 'admin'  – the restaurant owner: sees the dashboard, answers messages and
 *            manages the menu.
 * 'member' – anyone who registered through the site: signs in, reads the
 *            site, and can send a message.
 *
 * The role is stored on the user row rather than in a separate table because
 * a user has exactly one role and the site has no other account attributes
 * that need normalising.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('member')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
