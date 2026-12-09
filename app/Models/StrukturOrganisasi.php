<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StrukturOrganisasi extends Model
{
    use HasFactory, HandlesFiles;

    protected $table = 'struktur_organisasi';

    protected $fillable = [
        'jabatan',
        'nama',
        'foto_url',
        'parent_id',
        'urutan',
        'is_active',
    ];

    protected array $uploadFields = [
        'foto_url' => ['disk' => 'uploads', 'directory' => 'struktur-organisasi'],
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('urutan');
    }

    public function scopeRoot($query)
    {
        return $query->whereNull('parent_id');
    }
}
