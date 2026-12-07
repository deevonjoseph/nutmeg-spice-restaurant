<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

/**
 * Sample inbox so the dashboard has something to show on a fresh install.
 * The last one is deliberately left unread, which is what the badge on the
 * dashboard counts.
 */
class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'name' => 'Karen Felix',
                'email' => 'karen.felix@example.com',
                'subject' => 'Table for eight on Saturday',
                'body' => 'Good afternoon. Could you hold a table for eight people this Saturday at 7pm? Two of us are vegetarian, so please let us know what you would recommend from the menu.',
                'is_read' => true,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => 'Dwayne Charles',
                'email' => 'dwayne.charles@example.com',
                'subject' => 'Catering for a graduation lunch',
                'body' => 'We are graduating twenty-two students in March and would like to order Oil Down and chicken roti for the lunch. Can you send a quote, and do you deliver to Grand Anse?',
                'is_read' => true,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'name' => 'Priya Balgobin',
                'email' => 'priya.b@example.com',
                'subject' => 'Allergy question',
                'body' => 'Hello, does the macaroni pie contain any nut products? One of our party has a severe allergy and we wanted to check before we book.',
                'is_read' => false,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
        ];

        foreach ($samples as $sample) {
            Message::firstOrCreate(
                ['email' => $sample['email'], 'subject' => $sample['subject']],
                $sample,
            );
        }
    }
}
