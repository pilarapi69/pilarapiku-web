<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::allSettings();
        return $all[$key] ?? $default;
    }

    public static function put(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value) : (string) $value, 'group' => $group]);
        Cache::forget('app_settings');
    }

    public static function allSettings(): array
    {
        return Cache::remember('app_settings', 3600, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }
}
