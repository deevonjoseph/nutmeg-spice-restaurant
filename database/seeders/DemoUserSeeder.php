<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The two demo accounts used in testing and in the report.
 *
 * Both passwords are hashed by the model's `password => hashed` cast, so only
 * a bcrypt hash is ever written to the column. The plain words below exist
 * only so the report can state how to sign in.
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@nutmegspice.test'],
            [
                'name' => 'Chef Antoine',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::updateOrCreate(
            ['email' => 'member@nutmegspice.test'],
            [
                'name' => 'Guest Diner',
                'password' => 'password123',
                'role' => User::ROLE_MEMBER,
            ],
        );
    }
}
