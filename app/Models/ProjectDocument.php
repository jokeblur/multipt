<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

#[Fillable(['project_id', 'document_name', 'document_type', 'document_file', 'description', 'uploaded_by'])]
class ProjectDocument extends Model
{
    use HasFactory;

    public const DOCUMENT_TYPES = [
        'kontrak' => 'Kontrak',
        'spk' => 'SPK',
        'rab' => 'RAB',
        'gambar_kerja' => 'Gambar Kerja',
        'berita_acara' => 'Berita Acara',
        'invoice' => 'Invoice',
        'dokumen_pendukung' => 'Dokumen Pendukung',
        'dokumentasi_foto' => 'Dokumentasi Foto',
    ];

    public const FILE_EXTENSIONS = [
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'ppt',
        'pptx',
        'jpg',
        'jpeg',
        'png',
    ];

    public const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function deleteStoredFile(): void
    {
        $disk = Storage::disk('local');

        if ($disk->exists($this->document_file) && ! $disk->delete($this->document_file)) {
            throw new RuntimeException('File dokumen gagal dihapus.');
        }
    }

    public static function deleteStoredFilesForProject(Project $project): void
    {
        static::deleteStoredFiles(
            static::query()->where('project_id', $project->id),
        );
    }

    public static function deleteStoredFilesForCompany(Company $company): void
    {
        static::deleteStoredFiles(
            static::query()->whereHas(
                'project',
                fn (Builder $query): Builder => $query->where('company_id', $company->id),
            ),
        );
    }

    public static function deleteStoredFilesForUser(User $user): void
    {
        static::deleteStoredFiles(
            static::query()->where(function (Builder $query) use ($user): void {
                $query->where('uploaded_by', $user->id)
                    ->orWhereHas(
                        'project',
                        fn (Builder $projectQuery): Builder => $projectQuery->where('created_by', $user->id),
                    );
            }),
        );
    }

    /**
     * @param  Builder<ProjectDocument>  $query
     */
    private static function deleteStoredFiles(Builder $query): void
    {
        $query->select(['id', 'document_file'])->chunkById(
            100,
            function (Collection $documents): void {
                foreach ($documents as $document) {
                    $document->deleteStoredFile();
                }
            },
        );
    }
}
