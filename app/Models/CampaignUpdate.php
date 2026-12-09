<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignUpdate extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignUpdateFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id'];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'campaign_updates'],
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
