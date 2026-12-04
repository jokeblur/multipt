<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()) {
            return false;
        }

        Gate::authorize('update', $this->route('project'));

        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return [
            'company_id' => ['missing'],
            'project_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('projects', 'project_code')->ignore($project),
            ],
            'project_name' => ['required', 'string', 'max:255'],
            'project_location' => ['nullable', 'string', 'max:255'],
            'contract_number' => ['nullable', 'string', 'max:255'],
            'contract_value' => ['required', 'numeric', 'min:0', 'max:9999999999999.99'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['draft', 'persiapan', 'berjalan', 'tertunda', 'selesai', 'dibatalkan'])],
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'is_public' => $this->user()?->hasRole('super_admin') ? ['sometimes', 'boolean'] : ['missing'],
            'public_fields' => $this->user()?->hasRole('super_admin')
                ? ['nullable', 'required_if:is_public,1', 'array', 'max:5']
                : ['missing'],
            'public_fields.*' => ['string', 'distinct', Rule::in(array_keys(Project::PUBLIC_FIELDS))],
        ];
    }

    public function messages(): array
    {
        return [
            'company_id.missing' => 'PT dipilih melalui penunjukan dari daftar pengajuan.',
            'project_code.required' => 'Kode proyek wajib diisi.',
            'project_code.unique' => 'Kode proyek sudah digunakan.',
            'project_name.required' => 'Nama proyek wajib diisi.',
            'contract_value.required' => 'Nilai kontrak wajib diisi.',
            'contract_value.numeric' => 'Nilai kontrak harus berupa angka.',
            'contract_value.min' => 'Nilai kontrak tidak boleh kurang dari nol.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.date' => 'Tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required' => 'Status proyek wajib dipilih.',
            'status.in' => 'Status proyek yang dipilih tidak valid.',
            'progress_percentage.required' => 'Persentase progres wajib diisi.',
            'progress_percentage.integer' => 'Persentase progres harus berupa bilangan bulat.',
            'progress_percentage.between' => 'Persentase progres harus di antara 0 sampai 100.',
            'public_fields.required_if' => 'Pilih setidaknya satu informasi untuk ditampilkan di halaman publik.',
            'public_fields.*.in' => 'Informasi publik yang dipilih tidak valid.',
        ];
    }
}
