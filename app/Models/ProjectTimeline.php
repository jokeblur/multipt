<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'activity_name', 'start_date', 'end_date', 'status', 'description'])]
class ProjectTimeline extends Model
{
    use HasFactory;

    public const STATUSES = [
        'belum_dimulai' => 'Belum Dimulai',
        'berjalan' => 'Berjalan',
        'selesai' => 'Selesai',
        'tertunda' => 'Tertunda',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
