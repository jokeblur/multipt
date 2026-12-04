<?php

namespace App\Http\Requests;

use App\Models\ProjectApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProjectApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', ProjectApplication::class) ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'proposal' => ['required', 'file', 'mimes:pdf,doc,docx', 'extensions:pdf,doc,docx', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'proposal.required' => 'File proposal wajib diunggah.',
            'proposal.mimes' => 'Proposal harus berupa PDF, DOC, atau DOCX.',
            'proposal.extensions' => 'Ekstensi proposal harus PDF, DOC, atau DOCX.',
            'proposal.max' => 'Ukuran proposal maksimal 2 MB.',
            'proposal.uploaded' => 'Proposal gagal diunggah. Ukuran maksimal 2 MB.',
        ];
    }
}
