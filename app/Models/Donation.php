<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    /** @use HasFactory<\Database\Factories\DonationFactory> */
    use HasFactory, HandlesFiles;

    protected $fillable = [
        'order_id',
        'user_id',
        'campaign_id',
        'category_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'platform_fee',
        'payment_method',
        'payment_status',
        'is_anonymous',
        'message',
        'bukti_transfer',
        'paid_at',
        'verified_at',
        'verified_by',
    ];

    protected array $uploadFields = [
        'bukti_transfer' => ['disk' => 'uploads', 'directory' => 'bukti_transfer'],
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'paid_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (Donation $donation): void {
            $oldStatus = $donation->getOriginal('payment_status');
            $newStatus = $donation->getAttribute('payment_status');

            if ($oldStatus === $newStatus || !$donation->campaign_id) {
                return;
            }

            $campaign = $donation->campaign;

            if (!$campaign) {
                return;
            }

            if ($oldStatus !== 'paid' && $newStatus === 'paid') {
                $campaign->increment('current_amount', $donation->amount);
            } elseif ($oldStatus === 'paid' && $newStatus !== 'paid') {
                $campaign->decrement('current_amount', $donation->amount);
            }
        });

        static::deleting(function (Donation $donation): void {
            if ($donation->payment_status === 'paid' && $donation->campaign_id) {
                $campaign = $donation->campaign;
                if ($campaign) {
                    $campaign->decrement('current_amount', $donation->amount);
                }
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'btn_syariah' => 'Bank BTN Syariah / BSN',
            'jateng_syariah' => 'Bank Jateng Syariah',
            'bri' => 'Bank BRI',
            'bsi' => 'Bank Syariah Indonesia (BSI)',
            'qris' => 'QRIS',
            default => strtoupper(str_replace('_', ' ', $this->payment_method ?? '-')),
        };
    }
}
