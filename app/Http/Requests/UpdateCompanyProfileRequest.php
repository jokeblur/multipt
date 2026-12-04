<?php

namespace App\Http\Requests;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateCompanyProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $company = $user instanceof User ? $user->company : null;

        return $user instanceof User
            && $company instanceof Company
            && $user->hasRole('admin_pt')
            && $user->can('edit_company_profile')
            && $user->can('update', $company);
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'company_name' => ['required', 'string', 'max:100'],
            'npwp' => ['nullable', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('companies', 'email')->ignore($user->company_id),
            ],
            'director_name' => ['nullable', 'string', 'max:100'],
            'logo' => [
                'nullable',
                File::image()
                    ->max(2 * 1024)
                    ->dimensions(Rule::dimensions()->maxWidth(2000)->maxHeight(2000)),
                'extensions:jpg,jpeg,png,webp',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'email.required' => 'Email perusahaan wajib diisi.',
            'email.email' => 'Format email perusahaan tidak valid.',
            'email.unique' => 'Email perusahaan sudah digunakan.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.max' => 'Ukuran logo maksimal 2 MB.',
            'logo.dimensions' => 'Ukuran logo maksimal 2000 x 2000 piksel.',
            'logo.extensions' => 'Format logo harus JPG, PNG, atau WebP.',
        ];
    }
}
