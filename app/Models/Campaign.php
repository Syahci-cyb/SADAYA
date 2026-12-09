<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id'];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'campaigns'],
    ];

    protected function casts(): array
    {
        return [
            'end_date' => 'date',
            'is_active' => 'boolean',
            'current_amount' => 'decimal:2',
            'target_amount' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function campaignUpdates(): HasMany
    {
        return $this->hasMany(CampaignUpdate::class);
    }

    public function campaignDisbursements(): HasMany
    {
        return $this->hasMany(CampaignDisbursement::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
