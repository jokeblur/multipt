<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCompanyProfileRequest;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use LogicException;
use RuntimeException;
use Throwable;

class CompanyProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $company = $this->companyFor($user);
        $this->authorize('view', $company);
        $logoUrl = $company->logo_path === null
            ? null
            : Storage::disk('public')->url($company->logo_path);

        return view('companies.profile.edit', compact('company', 'logoUrl'));
    }

    public function update(UpdateCompanyProfileRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $company = $this->companyFor($user);
        $this->authorize('update', $company);

        $attributes = $request->validated();
        $logo = $attributes['logo'] ?? null;
        unset($attributes['logo']);

        $disk = Storage::disk('public');
        $oldLogoPath = $company->logo_path;
        $newLogoPath = null;

        if ($logo !== null) {
            if (! $logo instanceof UploadedFile) {
                throw new LogicException('A validated company logo upload is required.');
            }

            $storedPath = $logo->storePublicly('company-logos', 'public');

            if (! is_string($storedPath) || $storedPath === '') {
                throw new RuntimeException('Logo perusahaan gagal disimpan.');
            }

            $newLogoPath = $storedPath;
            $attributes['logo_path'] = $newLogoPath;
        }

        try {
            DB::transaction(function () use ($company, $attributes): void {
                if (! $company->update($attributes)) {
                    throw new RuntimeException('Profil perusahaan gagal diperbarui.');
                }
            });
        } catch (Throwable $exception) {
            if (
                $newLogoPath !== null
                && $disk->exists($newLogoPath)
                && ! $disk->delete($newLogoPath)
            ) {
                Log::error('Failed to clean up a company logo after a profile update error.', [
                    'path' => $newLogoPath,
                ]);
            }

            throw $exception;
        }

        if (
            $newLogoPath !== null
            && $oldLogoPath !== null
            && $disk->exists($oldLogoPath)
            && ! $disk->delete($oldLogoPath)
        ) {
            throw new RuntimeException('Logo perusahaan lama gagal dihapus.');
        }

        $this->recordActivity('Profil perusahaan diperbarui', "Profil perusahaan #{$company->id} diperbarui.");

        return $this->modalRedirect(redirect()->route('company-profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.'));
    }

    private function companyFor(User $user): Company
    {
        $company = $user->company;
        abort_unless($user->hasRole('admin_pt') && $company instanceof Company, 403);

        return $company;
    }
}
