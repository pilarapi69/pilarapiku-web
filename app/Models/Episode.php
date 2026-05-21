<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Episode extends Model
{
    use HasFactory;

    protected $fillable = [
        'anime_id', 'number', 'title', 'slug', 'thumbnail', 'duration',
        'views', 'is_premium', 'description', 'air_date',
    ];

    protected function casts(): array
    {
        return [
            'air_date' => 'datetime',
            'is_premium' => 'boolean',
            'number' => 'float',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (Episode $ep) {
            if (empty($ep->slug)) {
                $ep->slug = 'episode-' . rtrim(rtrim((string) $ep->number, '0'), '.');
            }
        });
    }

    public function anime(): BelongsTo
    {
        return $this->belongsTo(Anime::class);
    }

    public function sources(): HasMany
    {
        return $this->hasMany(VideoSource::class)->orderBy('sort_order');
    }

    public function subtitles(): HasMany
    {
        return $this->hasMany(Subtitle::class);
    }

    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class)->orderBy('sort_order');
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function thumbnailUrl(): string
    {
        if (!$this->thumbnail) {
            return $this->anime?->posterUrl() ?? 'https://placehold.co/640x360/0f0f23/a78bfa?text=Episode';
        }
        if (Str::startsWith($this->thumbnail, ['http://', 'https://'])) {
            return $this->thumbnail;
        }
        return asset('storage/' . ltrim($this->thumbnail, '/'));
    }

    public function displayNumber(): string
    {
        return rtrim(rtrim((string) $this->number, '0'), '.');
    }
}
