<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Http\Requests\UpdateCompanyRequest;
use App\Models\Company;
use App\Models\ProjectApplication;
use App\Models\ProjectDocument;
use App\Models\ProjectProgress;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:manage_companies')->except(['show']);
    }

    public function index(): View
    {
        $this->authorize('viewAny', Company::class);

        $companies = Company::with('users')->paginate(10);

        return view('companies.index', compact('companies'));
    }

    public function create(): View
    {
        $this->authorize('create', Company::class);

        return view('companies.create');
    }

    public function store(StoreCompanyRequest $request): RedirectResponse
    {
        $this->authorize('create', Company::class);

        $company = Company::create($request->validated());
        $this->recordActivity('Perusahaan dibuat', "Perusahaan #{$company->id} ditambahkan.");

        return redirect()->route('companies.index')
            ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

    public function show(Company $company): View
    {
        $this->authorize('view', $company);

        $company->load('users', 'projects');

        return view('companies.show', compact('company'));
    }

    public function edit(Company $company): View
    {
        $this->authorize('update', $company);

        return view('companies.edit', compact('company'));
    }

    public function update(UpdateCompanyRequest $request, Company $company): JsonResponse|RedirectResponse
    {
        $this->authorize('update', $company);

        $company->update($request->validated());
        $this->recordActivity('Perusahaan diperbarui', "Perusahaan #{$company->id} diperbarui.");

        return $this->modalRedirect(redirect()->route('companies.index')
            ->with('success', 'Perusahaan berhasil diperbarui.'));
    }

    public function destroy(Company $company): RedirectResponse
    {
        $this->authorize('delete', $company);

        if ($company->users()->count() > 0) {
            return redirect()->route('companies.index')
                ->with('error', 'Tidak dapat menghapus perusahaan yang masih memiliki pengguna.');
        }

        ProjectApplication::deleteStoredFilesForCompany($company);
        ProjectDocument::deleteStoredFilesForCompany($company);
        ProjectProgress::deleteStoredFilesForCompany($company);
        $company->deleteStoredLogo();
        $company->delete();
        $this->recordActivity('Perusahaan dihapus', "Perusahaan #{$company->id} dihapus.");

        return redirect()->route('companies.index')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }
}
