<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\ProjectTimeline;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectTimelineRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $project = $this->route('project');

        return $user !== null
            && $project instanceof Project
            && $user->can('update', $project);
    }

    public function rules(): array
    {
        return [
            'activity_name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(array_keys(ProjectTimeline::STATUSES))],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'activity_name.required' => 'Nama aktivitas wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Tanggal mulai tidak valid.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date' => 'Tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai aktivitas tidak boleh sebelum tanggal mulai.',
            'status.required' => 'Status aktivitas wajib dipilih.',
            'status.in' => 'Status aktivitas timeline tidak valid.',
        ];
    }
}
