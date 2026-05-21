<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'logo'];

    public static function booted(): void
    {
        static::creating(function (Studio $s) {
            if (empty($s->slug)) {
                $s->slug = Str::slug($s->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function animes(): HasMany
    {
        return $this->hasMany(Anime::class);
    }
}
