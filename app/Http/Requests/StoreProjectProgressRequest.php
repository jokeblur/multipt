<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\ProjectProgress;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $project = $this->route('project');

        return $user !== null
            && $project instanceof Project
            && $user->can('create', [ProjectProgress::class, $project]);
    }

    public function rules(): array
    {
        return [
            'progress_percentage' => ['required', 'integer', 'between:0,100'],
            'report_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
            'evidence_file' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'extensions:jpg,jpeg,png,pdf',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'progress_percentage.required' => 'Persentase progres wajib diisi.',
            'progress_percentage.integer' => 'Persentase progres harus berupa angka bulat.',
            'progress_percentage.between' => 'Persentase progres harus antara 0 dan 100.',
            'report_date.required' => 'Tanggal laporan wajib diisi.',
            'report_date.date' => 'Tanggal laporan tidak valid.',
            'report_date.before_or_equal' => 'Tanggal laporan tidak boleh di masa depan.',
            'evidence_file.mimes' => 'Format bukti progres harus JPG, JPEG, PNG, atau PDF.',
            'evidence_file.extensions' => 'Ekstensi bukti progres tidak diizinkan.',
            'evidence_file.max' => 'Ukuran bukti progres maksimal 10 MB.',
        ];
    }
}
