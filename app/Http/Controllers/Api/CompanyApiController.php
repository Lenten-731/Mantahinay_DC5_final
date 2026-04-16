<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\JsonResponse;

class CompanyApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Company::query()
                ->withCount('jobApplications')
                ->latest()
                ->get()
                ->map(fn (Company $company) => [
                    'id' => $company->id,
                    'name' => $company->name,
                    'industry' => $company->industry,
                    'location' => $company->location,
                    'website' => $company->website,
                    'job_applications_count' => $company->job_applications_count,
                ]),
        ]);
    }

    public function show(Company $company): JsonResponse
    {
        $company->loadCount('jobApplications');

        return response()->json([
            'data' => [
                'id' => $company->id,
                'name' => $company->name,
                'industry' => $company->industry,
                'website' => $company->website,
                'location' => $company->location,
                'contact_name' => $company->contact_name,
                'contact_email' => $company->contact_email,
                'notes' => $company->notes,
                'job_applications_count' => $company->job_applications_count,
            ],
        ]);
    }
}
