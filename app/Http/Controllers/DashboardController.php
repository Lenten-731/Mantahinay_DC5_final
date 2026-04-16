<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        $applicationQuery = JobApplication::query()
            ->with('company')
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id));

        $companyQuery = Company::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id));

        return Inertia::render('Dashboard', [
            'metrics' => [
                'applications' => (clone $applicationQuery)->count(),
                'interviews' => (clone $applicationQuery)->where('status', 'interview')->count(),
                'offers' => (clone $applicationQuery)->where('status', 'offer')->count(),
                'companies' => (clone $companyQuery)->count(),
            ],
            'recentApplications' => (clone $applicationQuery)
                ->latest()
                ->take(5)
                ->get()
                ->map(fn (JobApplication $application) => [
                    'id' => $application->id,
                    'position' => $application->position,
                    'status' => $application->status,
                    'application_date' => optional($application->application_date)->format('M d, Y'),
                    'company' => $application->company?->name,
                ]),
            'statusOptions' => JobApplication::STATUSES,
        ]);
    }
}
