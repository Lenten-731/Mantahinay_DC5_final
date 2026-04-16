<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\JobApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class JobApplicationController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Applications/Index', [
            'filters' => [
                'search' => $request->string('search')->toString(),
                'status' => $request->string('status')->toString(),
            ],
            'statusOptions' => JobApplication::STATUSES,
            'applications' => $this->applicationQuery($request)
                ->with('company')
                ->when(
                    $request->filled('search'),
                    fn (Builder $query) => $query->where(function (Builder $searchQuery) use ($request) {
                        $term = $request->string('search')->toString();

                        $searchQuery
                            ->where('position', 'like', "%{$term}%")
                            ->orWhere('source', 'like', "%{$term}%")
                            ->orWhereHas('company', fn (Builder $companyQuery) => $companyQuery->where('name', 'like', "%{$term}%"));
                    }),
                )
                ->when(
                    $request->filled('status'),
                    fn (Builder $query) => $query->where('status', $request->string('status')->toString()),
                )
                ->latest('application_date')
                ->paginate(8)
                ->withQueryString()
                ->through(fn (JobApplication $application) => [
                    'id' => $application->id,
                    'position' => $application->position,
                    'status' => $application->status,
                    'work_setup' => $application->work_setup,
                    'salary_expectation' => $application->salary_expectation,
                    'application_date' => optional($application->application_date)->toDateString(),
                    'job_url' => $application->job_url,
                    'source' => $application->source,
                    'company' => [
                        'id' => $application->company?->id,
                        'name' => $application->company?->name,
                    ],
                ]),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('Applications/Create', [
            'companies' => $this->companyOptions($request),
            'statusOptions' => JobApplication::STATUSES,
            'workSetups' => JobApplication::WORK_SETUPS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateApplication($request);

        $request->user()->jobApplications()->create($validated);

        return redirect()->route('applications.index')->with('success', 'Job application created successfully.');
    }

    public function show(Request $request, JobApplication $application): Response
    {
        $this->ensureOwnership($request, $application);
        $application->load('company', 'user');

        return Inertia::render('Applications/Show', [
            'application' => [
                'id' => $application->id,
                'position' => $application->position,
                'status' => $application->status,
                'work_setup' => $application->work_setup,
                'salary_expectation' => $application->salary_expectation,
                'application_date' => optional($application->application_date)->toDateString(),
                'job_url' => $application->job_url,
                'source' => $application->source,
                'notes' => $application->notes,
                'company' => [
                    'id' => $application->company?->id,
                    'name' => $application->company?->name,
                    'website' => $application->company?->website,
                    'location' => $application->company?->location,
                    'contact_name' => $application->company?->contact_name,
                    'contact_email' => $application->company?->contact_email,
                ],
                'user' => [
                    'name' => $application->user?->name,
                    'email' => $application->user?->email,
                ],
            ],
        ]);
    }

    public function edit(Request $request, JobApplication $application): Response
    {
        $this->ensureOwnership($request, $application);

        return Inertia::render('Applications/Edit', [
            'application' => [
                'id' => $application->id,
                'company_id' => $application->company_id,
                'position' => $application->position,
                'status' => $application->status,
                'work_setup' => $application->work_setup,
                'salary_expectation' => $application->salary_expectation,
                'application_date' => optional($application->application_date)->toDateString(),
                'job_url' => $application->job_url,
                'source' => $application->source,
                'notes' => $application->notes,
            ],
            'companies' => $this->companyOptions($request),
            'statusOptions' => JobApplication::STATUSES,
            'workSetups' => JobApplication::WORK_SETUPS,
        ]);
    }

    public function update(Request $request, JobApplication $application): RedirectResponse
    {
        $this->ensureOwnership($request, $application);

        $application->update($this->validateApplication($request));

        return redirect()->route('applications.index')->with('success', 'Job application updated successfully.');
    }

    public function destroy(Request $request, JobApplication $application): RedirectResponse
    {
        $this->ensureOwnership($request, $application);

        $application->delete();

        return redirect()->route('applications.index')->with('success', 'Job application deleted successfully.');
    }

    private function validateApplication(Request $request): array
    {
        $companyIds = ($request->user()->isAdmin() ? Company::query() : $request->user()->companies())
            ->pluck('id')
            ->all();

        return $request->validate([
            'company_id' => ['required', 'integer', Rule::in($companyIds)],
            'position' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:'.implode(',', JobApplication::STATUSES)],
            'work_setup' => ['required', 'in:'.implode(',', JobApplication::WORK_SETUPS)],
            'salary_expectation' => ['nullable', 'numeric', 'min:0'],
            'application_date' => ['required', 'date'],
            'job_url' => ['nullable', 'url', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function applicationQuery(Request $request): Builder|HasMany
    {
        return $request->user()->isAdmin()
            ? JobApplication::query()
            : $request->user()->jobApplications();
    }

    private function companyOptions(Request $request): array
    {
        return ($request->user()->isAdmin() ? Company::query() : $request->user()->companies())
            ->orderBy('name')
            ->get(['id', 'name'])
            ->toArray();
    }

    private function ensureOwnership(Request $request, JobApplication $application): void
    {
        abort_unless($request->user()->isAdmin() || $application->user_id === $request->user()->id, 403);
    }
}
