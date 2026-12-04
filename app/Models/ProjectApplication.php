<?php

namespace App\Models;

use Database\Factories\ProjectApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

#[Fillable(['project_id', 'company_id', 'submitted_by', 'proposal_path'])]
class ProjectApplication extends Model
{
    /** @use HasFactory<ProjectApplicationFactory> */
    use HasFactory;

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public static function deleteStoredFilesForProject(Project $project): void
    {
        static::deleteStoredFiles(static::query()->where('project_id', $project->id));
    }

    public static function deleteStoredFilesForCompany(Company $company): void
    {
        static::deleteStoredFiles(static::query()->where(function (Builder $query) use ($company): void {
            $query->where('company_id', $company->id)
                ->orWhereHas('project', fn (Builder $projects): Builder => $projects->where('company_id', $company->id));
        }));
    }

    public static function deleteStoredFilesForUser(User $user): void
    {
        static::deleteStoredFiles(static::query()->whereHas(
            'project',
            fn (Builder $projects): Builder => $projects->where('created_by', $user->id),
        ));
    }

    /**
     * @param  Builder<ProjectApplication>  $query
     */
    private static function deleteStoredFiles(Builder $query): void
    {
        $disk = Storage::disk('local');
        $query->select(['id', 'proposal_path'])->chunkById(100, function (Collection $applications) use ($disk): void {
            foreach ($applications as $application) {
                if ($disk->exists($application->proposal_path) && ! $disk->delete($application->proposal_path)) {
                    throw new RuntimeException('File proposal gagal dihapus.');
                }
            }
        });
    }
}
