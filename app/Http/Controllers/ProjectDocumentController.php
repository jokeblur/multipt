<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectDocumentRequest;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use LogicException;
use RuntimeException;
use Throwable;

class ProjectDocumentController extends Controller
{
    public function index(Project $project): View
    {
        $this->authorize('viewAny', [ProjectDocument::class, $project]);

        $documents = $project->documents()
            ->with(['uploader', 'project'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);
        $uploadableDocumentTypes = auth()->user()->can('upload_document')
            ? ProjectDocument::DOCUMENT_TYPES
            : array_intersect_key(ProjectDocument::DOCUMENT_TYPES, ['dokumentasi_foto' => true]);
        $documentTypes = ProjectDocument::DOCUMENT_TYPES;

        return view('projects.documents.index', compact(
            'project',
            'documents',
            'documentTypes',
            'uploadableDocumentTypes',
        ));
    }

    public function store(StoreProjectDocumentRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $file = $request->file('document_file');
        $user = $request->user();

        if (! $file instanceof UploadedFile || ! $user instanceof User) {
            throw new LogicException('A validated upload and authenticated user are required.');
        }

        $disk = Storage::disk('local');
        $path = $file->store("projects/{$project->id}/documents", 'local');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('File dokumen gagal disimpan.');
        }

        try {
            $document = DB::transaction(fn (): ProjectDocument => $project->documents()->create([
                'document_name' => $validated['document_name'],
                'document_type' => $validated['document_type'],
                'document_file' => $path,
                'description' => $validated['description'] ?? null,
                'uploaded_by' => $user->id,
            ]));
        } catch (Throwable $exception) {
            if ($disk->exists($path) && ! $disk->delete($path)) {
                Log::error('Failed to clean up a project document upload after a database error.', [
                    'path' => $path,
                ]);
            }

            throw $exception;
        }

        $this->recordActivity(
            'Dokumen proyek diunggah',
            "Dokumen #{$document->id} pada proyek #{$project->id} diunggah.",
        );

        return redirect()->route('projects.documents.index', $project)
            ->with('success', 'Dokumen proyek berhasil diunggah.');
    }

    public function download(Project $project, ProjectDocument $document)
    {
        $this->authorize('download', $document);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->document_file), 404);

        $fileName = Str::slug($document->document_name) ?: 'dokumen';
        $extension = Str::lower(pathinfo($document->document_file, PATHINFO_EXTENSION));

        return $disk->download($document->document_file, "{$fileName}.{$extension}");
    }

    public function destroy(Project $project, ProjectDocument $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        $document->deleteStoredFile();

        if (! $document->delete()) {
            throw new RuntimeException('Data dokumen gagal dihapus.');
        }

        $this->recordActivity(
            'Dokumen proyek dihapus',
            "Dokumen #{$document->id} pada proyek #{$project->id} dihapus.",
        );

        return redirect()->route('projects.documents.index', $project)
            ->with('success', 'Dokumen proyek berhasil dihapus.');
    }
}
