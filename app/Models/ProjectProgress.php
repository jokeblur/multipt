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

#[Fillable([
    'project_id',
    'progress_percentage',
    'report_date',
    'description',
    'evidence_file',
    'created_by',
    'approval_status',
    'approved_by',
    'approved_at',
])]
class ProjectProgress extends Model
{
    use HasFactory;

    public const APPROVAL_PENDING = 'pending';

    public const APPROVAL_APPROVED = 'approved';

    protected $table = 'project_progress';

    protected $attributes = [
        'approval_status' => self::APPROVAL_PENDING,
    ];

    protected $casts = [
        'report_date' => 'date',
        'approved_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function deleteStoredFile(): void
    {
        if ($this->evidence_file === null) {
            return;
        }

        $disk = Storage::disk('local');

        if ($disk->exists($this->evidence_file) && ! $disk->delete($this->evidence_file)) {
            throw new RuntimeException('File bukti progres gagal dihapus.');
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
                $query->where('created_by', $user->id)
                    ->orWhereHas(
                        'project',
                        fn (Builder $projectQuery): Builder => $projectQuery->where('created_by', $user->id),
                    );
            }),
        );
    }

    /**
     * @param  Builder<ProjectProgress>  $query
     */
    private static function deleteStoredFiles(Builder $query): void
    {
        $query->select(['id', 'evidence_file'])->chunkById(
            100,
            function (Collection $reports): void {
                foreach ($reports as $report) {
                    $report->deleteStoredFile();
                }
            },
        );
    }
}
