<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'body', 'is_published', 'meta_description'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public static function booted(): void
    {
        static::creating(function (Page $p) {
            if (empty($p->slug)) $p->slug = Str::slug($p->title);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
