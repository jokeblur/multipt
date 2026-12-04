<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['company_id', 'project_code', 'project_name', 'project_location', 'contract_number', 'contract_value', 'start_date', 'end_date', 'description', 'status', 'progress_percentage', 'created_by', 'is_public', 'public_fields'])]
class Project extends Model
{
    use HasFactory;

    public const PUBLIC_FIELDS = [
        'project_name' => 'Nama proyek',
        'project_location' => 'Lokasi',
        'description' => 'Deskripsi',
        'contract_value' => 'Nilai kontrak',
        'project_dates' => 'Tanggal proyek',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'contract_value' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'is_public' => 'boolean',
        'public_fields' => 'array',
        'public_snapshot' => 'array',
    ];

    public function refreshPublicSnapshot(): void
    {
        if (! $this->is_public) {
            $this->public_snapshot = null;

            return;
        }

        $values = [
            'project_name' => $this->project_name,
            'project_location' => $this->project_location,
            'description' => $this->description,
            'contract_value' => $this->contract_value,
            'project_dates' => [
                'start' => $this->start_date?->format('d M Y'),
                'end' => $this->end_date?->format('d M Y'),
            ],
        ];

        $this->public_snapshot = array_intersect_key($values, array_flip($this->public_fields ?? []));
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(ProjectApplication::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(ProjectProgress::class);
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(ProjectTimeline::class);
    }

    public function getLatestProgressAttribute()
    {
        return $this->progress()->latest('report_date')->first();
    }
}
