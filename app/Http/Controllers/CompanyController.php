<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CompanyController extends Controller
{
    public function index(Request $request): Response
    {
        return Inertia::render('Companies/Index', [
            'filters' => [
                'search' => $request->string('search')->toString(),
            ],
            'companies' => $this->companyQuery($request)
                ->withCount('jobApplications')
                ->when(
                    $request->filled('search'),
                    fn (Builder $query) => $query->where(function (Builder $searchQuery) use ($request) {
                        $term = $request->string('search')->toString();

                        $searchQuery
                            ->where('name', 'like', "%{$term}%")
                            ->orWhere('industry', 'like', "%{$term}%")
                            ->orWhere('location', 'like', "%{$term}%");
                    }),
                )
                ->latest()
                ->paginate(8)
                ->withQueryString()
                ->through(fn (Company $company) => [
                    'id' => $company->id,
                    'name' => $company->name,
                    'industry' => $company->industry,
                    'location' => $company->location,
                    'website' => $company->website,
                    'contact_name' => $company->contact_name,
                    'contact_email' => $company->contact_email,
                    'job_applications_count' => $company->job_applications_count,
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Companies/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCompany($request);

        $request->user()->companies()->create($validated);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    public function edit(Request $request, Company $company): Response
    {
        $this->ensureOwnership($request, $company);

        return Inertia::render('Companies/Edit', [
            'company' => $company,
        ]);
    }

    public function update(Request $request, Company $company): RedirectResponse
    {
        $this->ensureOwnership($request, $company);

        $company->update($this->validateCompany($request, $company));

        return redirect()->route('companies.index')->with('success', 'Company updated successfully.');
    }

    public function destroy(Request $request, Company $company): RedirectResponse
    {
        $this->ensureOwnership($request, $company);

        $company->delete();

        return redirect()->route('companies.index')->with('success', 'Company deleted successfully.');
    }

    private function validateCompany(Request $request, ?Company $company = null): array
    {
        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('companies', 'name')
                    ->where('user_id', $company?->user_id ?? $request->user()->id)
                    ->ignore($company),
            ],
            'industry' => ['nullable', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function companyQuery(Request $request): Builder|HasMany
    {
        return $request->user()->isAdmin()
            ? Company::query()
            : $request->user()->companies();
    }

    private function ensureOwnership(Request $request, Company $company): void
    {
        abort_unless($request->user()->isAdmin() || $company->user_id === $request->user()->id, 403);
    }
}
