<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('manage_companies');
    }

    public function rules(): array
    {
        return [
            'company_code' => ['required', 'string', 'max:20', 'unique:companies,company_code,' . $this->company->id],
            'company_name' => ['required', 'string', 'max:100'],
            'npwp' => ['nullable', 'string', 'max:15'],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:companies,email,' . $this->company->id],
            'director_name' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    public function messages(): array
    {
        return [
            'company_code.required' => 'Kode perusahaan wajib diisi.',
            'company_code.unique' => 'Kode perusahaan sudah digunakan.',
            'company_name.required' => 'Nama perusahaan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'status.required' => 'Status wajib dipilih.',
        ];
    }
}
