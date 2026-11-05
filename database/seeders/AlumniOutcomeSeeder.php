<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\AlumniOutcome;
use App\Models\User;
use Illuminate\Database\Seeder;

final class AlumniOutcomeSeeder extends Seeder
{
    public function run(): void
    {
        $alumni = User::where('role', 'student')->get();

        if ($alumni->isEmpty()) {
            $this->command?->warn('No student users found, skipping AlumniOutcomeSeeder');
            return;
        }

        $rounds = ['6_month', '12_month', '24_month'];
        $statuses = ['employed', 'self_employed', 'studying', 'unemployed', 'not_seeking'];
        $sectors = ['Technology', 'Manufacturing', 'Healthcare', 'Education', 'Finance', 'Agriculture'];
        $salaryBands = ['<20k', '20-50k', '50-100k', '100-200k', '200k+'];

        foreach ($alumni as $user) {
            foreach ($rounds as $round) {
                if (rand(0, 1)) {
                    AlumniOutcome::firstOrCreate(
                        ['alumni_id' => $user->id, 'survey_round' => $round],
                        [
                            'employment_status' => $statuses[array_rand($statuses)],
                            'current_role' => 'Software Engineer',
                            'current_company' => 'Tech Corp',
                            'sector' => $sectors[array_rand($sectors)],
                            'salary_band' => $salaryBands[array_rand($salaryBands)],
                            'satisfaction_score' => rand(1, 5),
                            'relevance_score' => rand(1, 5),
                            'feedback' => 'Great experience during attachment.',
                            'consent_research' => true,
                            'submitted_at' => now()->subMonths(rand(1, 24)),
                        ]
                    );
                }
            }
        }
    }
}