<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Seeds everything a fresh install needs to look and behave like the real
 * site: two demo accounts, the opening menu, and a small inbox.
 *
 * Run with: php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            DemoUserSeeder::class,
            MenuSeeder::class,
            MessageSeeder::class,
        ]);
    }
}
