<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    /** @use HasFactory<\Database\Factories\BannerFactory> */
    use HasFactory, HandlesFiles;

    protected $fillable = [
        'image',
        'is_active',
    ];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'banners'],
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
