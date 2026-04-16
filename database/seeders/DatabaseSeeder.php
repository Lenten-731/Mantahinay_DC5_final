<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@jobtracker.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ],
        );

        $demoUser = User::query()->updateOrCreate(
            ['email' => 'demo@jobtracker.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
        );

        User::factory(3)->create();

        $companies = collect([
            [
                'user_id' => $demoUser->id,
                'name' => 'OpenAI',
                'industry' => 'Artificial Intelligence',
                'website' => 'https://openai.com',
                'location' => 'San Francisco, CA',
                'contact_name' => 'Alex Johnson',
                'contact_email' => 'alex@openai.com',
                'notes' => 'High-priority target company for backend and AI roles.',
            ],
            [
                'user_id' => $demoUser->id,
                'name' => 'Stripe',
                'industry' => 'Fintech',
                'website' => 'https://stripe.com',
                'location' => 'South San Francisco, CA',
                'contact_name' => 'Jamie Cruz',
                'contact_email' => 'jamie@stripe.com',
                'notes' => 'Strong Laravel and API engineering team.',
            ],
            [
                'user_id' => $demoUser->id,
                'name' => 'GitLab',
                'industry' => 'DevOps',
                'website' => 'https://gitlab.com',
                'location' => 'Remote',
                'contact_name' => 'Sam Lee',
                'contact_email' => 'sam@gitlab.com',
                'notes' => 'Remote-first culture with clear hiring stages.',
            ],
            [
                'user_id' => $admin->id,
                'name' => 'Acme Careers',
                'industry' => 'Recruitment',
                'website' => 'https://example.com',
                'location' => 'New York, NY',
                'contact_name' => 'Taylor Reed',
                'contact_email' => 'taylor@example.com',
                'notes' => 'Admin-managed seed company.',
            ],
        ])->map(fn (array $data) => Company::query()->updateOrCreate(
            ['name' => $data['name'], 'user_id' => $data['user_id']],
            $data,
        ));

        $demoCompanies = $companies->where('user_id', $demoUser->id)->values();

        $applications = [
            [
                'user_id' => $demoUser->id,
                'company_id' => $demoCompanies[0]->id,
                'position' => 'Senior Laravel Developer',
                'status' => 'interview',
                'work_setup' => 'remote',
                'salary_expectation' => 120000,
                'application_date' => Carbon::today()->subDays(10)->toDateString(),
                'job_url' => 'https://careers.example.com/openai-laravel',
                'source' => 'LinkedIn',
                'notes' => 'Completed initial recruiter screening.',
            ],
            [
                'user_id' => $demoUser->id,
                'company_id' => $demoCompanies[1]->id,
                'position' => 'Full Stack Engineer',
                'status' => 'applied',
                'work_setup' => 'hybrid',
                'salary_expectation' => 100000,
                'application_date' => Carbon::today()->subDays(6)->toDateString(),
                'job_url' => 'https://careers.example.com/stripe-fullstack',
                'source' => 'Company Website',
                'notes' => 'Waiting for recruiter response.',
            ],
            [
                'user_id' => $demoUser->id,
                'company_id' => $demoCompanies[2]->id,
                'position' => 'Vue Frontend Engineer',
                'status' => 'offer',
                'work_setup' => 'remote',
                'salary_expectation' => 115000,
                'application_date' => Carbon::today()->subDays(18)->toDateString(),
                'job_url' => 'https://careers.example.com/gitlab-vue',
                'source' => 'Referral',
                'notes' => 'Offer expected this week.',
            ],
            [
                'user_id' => $demoUser->id,
                'company_id' => $demoCompanies[1]->id,
                'position' => 'Backend API Engineer',
                'status' => 'rejected',
                'work_setup' => 'onsite',
                'salary_expectation' => 98000,
                'application_date' => Carbon::today()->subDays(25)->toDateString(),
                'job_url' => 'https://careers.example.com/stripe-api',
                'source' => 'Indeed',
                'notes' => 'Rejected after technical exam.',
            ],
        ];

        foreach ($applications as $application) {
            JobApplication::query()->updateOrCreate(
                [
                    'user_id' => $application['user_id'],
                    'company_id' => $application['company_id'],
                    'position' => $application['position'],
                ],
                $application,
            );
        }

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
        );
    }
}
