<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignDisbursement extends Model
{
    /** @use HasFactory<\Database\Factories\CampaignDisbursementFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id'];

    protected array $uploadFields = [
        'proof_of_transfer' => ['disk' => 'uploads', 'directory' => 'disbursements'],
    ];

    protected function casts(): array
    {
        return [
            'disbursement_date' => 'date',
            'platform_fee' => 'decimal:2',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
