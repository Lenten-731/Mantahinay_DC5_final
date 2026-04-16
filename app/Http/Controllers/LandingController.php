<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\JobApplication;
use Inertia\Inertia;
use Inertia\Response;

class LandingController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Landing', [
            'metrics' => [
                'applications' => JobApplication::query()->count(),
                'companies' => Company::query()->count(),
                'offers' => JobApplication::query()->where('status', 'offer')->count(),
            ],
        ]);
    }
}
