<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Str;

class Anime extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'alt_title', 'slug', 'synopsis', 'poster', 'banner', 'trailer_url',
        'type', 'source', 'status', 'country', 'year', 'season',
        'total_episodes', 'rating', 'duration', 'studio_id',
        'mal_id', 'anilist_id', 'views', 'is_featured', 'is_premium',
        'released_at', 'release_day', 'meta_title', 'meta_description', 'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'released_at' => 'date',
            'is_featured' => 'boolean',
            'is_premium' => 'boolean',
            'rating' => 'decimal:2',
        ];
    }

    public static function booted(): void
    {
        static::creating(function (Anime $anime) {
            if (empty($anime->slug)) {
                $anime->slug = static::uniqueSlug($anime->title);
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base ?: 'anime';
        $i = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . ++$i;
        }
        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'anime_genre');
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderBy('number');
    }

    public function latestEpisodes(): HasMany
    {
        return $this->hasMany(Episode::class)->orderByDesc('number');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function posterUrl(): string
    {
        if (!$this->poster) {
            return 'https://placehold.co/300x420/0f0f23/a78bfa?text=' . urlencode($this->title);
        }
        if (Str::startsWith($this->poster, ['http://', 'https://'])) {
            return $this->poster;
        }
        return asset('storage/' . ltrim($this->poster, '/'));
    }

    public function bannerUrl(): string
    {
        if (!$this->banner) {
            return $this->posterUrl();
        }
        if (Str::startsWith($this->banner, ['http://', 'https://'])) {
            return $this->banner;
        }
        return asset('storage/' . ltrim($this->banner, '/'));
    }

    public function scopeOngoing($q)
    {
        return $q->where('status', 'ongoing');
    }

    public function scopeCompleted($q)
    {
        return $q->where('status', 'completed');
    }

    public function scopePopular($q)
    {
        return $q->orderByDesc('views');
    }

    public function scopeTrending($q)
    {
        return $q->orderByDesc('rating')->orderByDesc('views');
    }

    public function scopeDonghua($q)
    {
        return $q->where('source', 'donghua');
    }

    public function scopeAnime($q)
    {
        return $q->where('source', 'anime');
    }
}
