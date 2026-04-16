<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicApiController extends Controller
{
    public function landingMetrics(): JsonResponse
    {
        return response()->json([
            'data' => [
                'applications' => JobApplication::query()->count(),
                'companies' => Company::query()->count(),
                'offers' => JobApplication::query()->where('status', 'offer')->count(),
                'interviews' => JobApplication::query()->where('status', 'interview')->count(),
            ],
        ]);
    }

    public function statusOptions(): JsonResponse
    {
        return response()->json([
            'data' => JobApplication::STATUSES,
        ]);
    }

    public function dashboardStats(Request $request): JsonResponse
    {
        $user = $request->user();

        $applicationQuery = JobApplication::query()
            ->when(! $user->isAdmin(), fn ($query) => $query->where('user_id', $user->id));

        return response()->json([
            'data' => [
                'applications' => (clone $applicationQuery)->count(),
                'interviews' => (clone $applicationQuery)->where('status', 'interview')->count(),
                'offers' => (clone $applicationQuery)->where('status', 'offer')->count(),
                'wishlist' => (clone $applicationQuery)->where('status', 'wishlist')->count(),
            ],
        ]);
    }
}
