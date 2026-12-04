<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

#[Fillable(['company_code', 'company_name', 'npwp', 'address', 'phone', 'email', 'director_name', 'status', 'logo_path'])]
class Company extends Model
{
    use HasFactory;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function getProjectCountAttribute(): int
    {
        return $this->projects()->count();
    }

    public function getTotalContractValueAttribute(): float
    {
        return $this->projects()->sum('contract_value');
    }

    public function deleteStoredLogo(): void
    {
        if ($this->logo_path === null) {
            return;
        }

        $disk = Storage::disk('public');

        if ($disk->exists($this->logo_path) && ! $disk->delete($this->logo_path)) {
            throw new RuntimeException('Logo perusahaan gagal dihapus.');
        }
    }
}
