<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Slider extends Model
{
    protected $fillable = ['anime_id', 'title', 'subtitle', 'image', 'link', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function anime(): BelongsTo { return $this->belongsTo(Anime::class); }

    public function imageUrl(): string
    {
        if (!$this->image) return 'https://placehold.co/1600x600/0f0f23/a78bfa?text=' . urlencode($this->title);
        if (Str::startsWith($this->image, ['http://', 'https://'])) return $this->image;
        return asset('storage/' . ltrim($this->image, '/'));
    }
}
