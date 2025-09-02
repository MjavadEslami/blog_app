<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    protected $casts = [
        'published_at' => 'datetime'
    ];

    public function scopeFeatured(Builder $qurey): Builder
    {
        return $qurey->where('featured', true);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function getExcerpt(): string
    {
        return Str::limit(strip_tags($this->body), 150);
    }

    public function getReadingTime(): float
    {
        $time = round(str_word_count($this->body) / 260);
        return ($time < 1) ? 1 : $time;
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'post_like');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
