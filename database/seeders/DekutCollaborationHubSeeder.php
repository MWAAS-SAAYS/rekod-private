<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DekutCollaborationHub;
use App\Models\User;
use Illuminate\Database\Seeder;

final class DekutCollaborationHubSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'university')->first();

        if (!$admin) {
            $this->command?->warn('No university user found, skipping DekutCollaborationHubSeeder');
            return;
        }

        $eventTypes = ['virtual', 'physical', 'hybrid'];
        $statuses = ['scheduled', 'live', 'completed', 'cancelled'];

        for ($i = 0; $i < 5; $i++) {
            DekutCollaborationHub::create([
                'title' => 'DeKUT Collaboration Hub ' . ($i + 1),
                'description' => 'Sample collaboration hub for industry-university engagement.',
                'event_type' => $eventTypes[array_rand($eventTypes)],
                'event_date' => now()->addDays(rand(1, 90)),
                'duration_minutes' => rand(1, 4) * 60,
                'location' => $eventTypes[0] === 'physical' ? 'DeKUT Main Campus' : null,
                'organizer_id' => $admin->id,
                'target_fields' => [1, 2, 3],
                'max_attendees' => rand(20, 100),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}