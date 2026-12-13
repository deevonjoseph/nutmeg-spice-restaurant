<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * The three demo accounts used in testing and in the report: the owner, a
 * diner, and a member of staff on the restaurant's own email domain.
 *
 * Every password is hashed by the model's `password => hashed` cast, so only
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
                'password' => '123',
                'role' => User::ROLE_ADMIN,
            ],
        );

        User::updateOrCreate(
            ['email' => 'member@nutmegspice.test'],
            [
                'name' => 'Guest Diner',
                'password' => '123',
                'role' => User::ROLE_MEMBER,
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@nutmegspice.gd'],
            [
                'name' => 'Host Marcia',
                'password' => '123',
                'role' => User::ROLE_STAFF,
            ],
        );
    }
}
