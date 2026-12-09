<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    /** @use HasFactory<\Database\Factories\GalleryFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id'];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'galleries'],
    ];
}
