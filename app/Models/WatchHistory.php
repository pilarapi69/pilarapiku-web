<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WatchHistory extends Model
{
    protected $table = 'watch_history';

    protected $fillable = [
        'user_id', 'anime_id', 'episode_id', 'current_time', 'duration', 'completed',
    ];

    protected function casts(): array
    {
        return [
            'completed' => 'boolean',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function anime(): BelongsTo { return $this->belongsTo(Anime::class); }
    public function episode(): BelongsTo { return $this->belongsTo(Episode::class); }
}
