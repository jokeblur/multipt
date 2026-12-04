<?php

namespace App\Http\Requests;

use App\Models\Project;
use App\Models\ProjectDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $project = $this->route('project');

        return $user !== null
            && $project instanceof Project
            && $user->can('create', [ProjectDocument::class, $project]);
    }

    public function rules(): array
    {
        $canUploadAnyDocument = $this->user()?->can('upload_document') ?? false;
        $allowedDocumentTypes = $canUploadAnyDocument
            ? array_keys(ProjectDocument::DOCUMENT_TYPES)
            : ['dokumentasi_foto'];
        $allowedExtensions = $this->input('document_type') === 'dokumentasi_foto'
            ? ProjectDocument::IMAGE_EXTENSIONS
            : ProjectDocument::FILE_EXTENSIONS;

        return [
            'document_name' => ['required', 'string', 'max:255'],
            'document_type' => ['required', Rule::in($allowedDocumentTypes)],
            'document_file' => [
                'required',
                'file',
                'mimes:'.implode(',', $allowedExtensions),
                'extensions:'.implode(',', $allowedExtensions),
                'max:10240',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_name.required' => 'Nama dokumen wajib diisi.',
            'document_type.required' => 'Kategori dokumen wajib dipilih.',
            'document_type.in' => 'Kategori dokumen tidak tersedia untuk akun Anda.',
            'document_file.required' => 'File dokumen wajib diunggah.',
            'document_file.mimes' => 'Format file dokumen tidak diizinkan.',
            'document_file.extensions' => 'Ekstensi file dokumen tidak diizinkan.',
            'document_file.max' => 'Ukuran file maksimal 10 MB.',
        ];
    }
}
