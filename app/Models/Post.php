<?php

namespace App\Models;

use App\Traits\HandlesFiles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory, HandlesFiles;

    protected $guarded = ['id'];

    protected array $uploadFields = [
        'image' => ['disk' => 'uploads', 'directory' => 'posts'],
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'view_count' => 'integer',
        ];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function getExcerptAttribute(): string
    {
        return strip_tags(substr($this->content, 0, 160)) . '...';
    }
}
