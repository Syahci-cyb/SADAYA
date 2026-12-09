<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Membership extends Model
{
    /** @use HasFactory<\Database\Factories\MembershipFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id', 'status', 'user_id'];

    protected array $uploadFields = [
        'photo' => ['disk' => 'uploads', 'directory' => 'membership_photos'],
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'social_media' => 'array',
            'organizational_history' => 'array',
            'skills' => 'array',
            'vehicles' => 'array',
            'social_assistance' => 'array',
            'business_promotions' => 'array',
            'business_legalities' => 'array',
            'mpsi_membership_type' => 'array',
            'monthly_donation_amount' => 'array',
            'mpsi_savings_program' => 'array',
            'statement_accepted' => 'boolean',
            'statement_date' => 'date',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::saving(function (Membership $membership) {
            if ($membership->first_name) {
                $membership->name = trim($membership->first_name . ' ' . $membership->last_name);
            }
        });

        static::saved(function (Membership $membership) {
            if ($membership->user) {
                if ($membership->status === 'approved') {
                    $membership->user()->update(['role' => 'member']);
                } elseif ($membership->status === 'rejected' || $membership->status === 'pending') {
                    if ($membership->user->role === 'member') {
                        $membership->user()->update(['role' => 'user']);
                    }
                }
            }
        });

        static::deleted(function (Membership $membership) {
            if ($membership->user && $membership->user->role === 'member') {
                $membership->user()->update(['role' => 'user']);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
