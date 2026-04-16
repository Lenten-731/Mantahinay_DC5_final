<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Http\JsonResponse;

class JobApplicationApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => JobApplication::query()
                ->with('company')
                ->latest('application_date')
                ->get()
                ->map(fn (JobApplication $application) => [
                    'id' => $application->id,
                    'position' => $application->position,
                    'status' => $application->status,
                    'work_setup' => $application->work_setup,
                    'application_date' => optional($application->application_date)->toDateString(),
                    'source' => $application->source,
                    'company' => $application->company?->name,
                ]),
        ]);
    }

    public function show(JobApplication $application): JsonResponse
    {
        $application->load('company', 'user');

        return response()->json([
            'data' => [
                'id' => $application->id,
                'position' => $application->position,
                'status' => $application->status,
                'work_setup' => $application->work_setup,
                'salary_expectation' => $application->salary_expectation,
                'application_date' => optional($application->application_date)->toDateString(),
                'job_url' => $application->job_url,
                'source' => $application->source,
                'notes' => $application->notes,
                'company' => $application->company?->only('id', 'name', 'website', 'location'),
                'user' => $application->user?->only('id', 'name', 'email'),
            ],
        ]);
    }
}
