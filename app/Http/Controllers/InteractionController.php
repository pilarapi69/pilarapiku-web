<?php

namespace App\Http\Controllers;

use App\Models\Anime;
use App\Models\Bookmark;
use App\Models\Comment;
use App\Models\Episode;
use App\Models\Rating;
use Illuminate\Http\Request;

class InteractionController extends Controller
{
    public function toggleBookmark(Anime $anime)
    {
        if (!auth()->check()) return response()->json(['ok' => false], 401);
        $existing = Bookmark::where(['user_id' => auth()->id(), 'anime_id' => $anime->id])->first();
        if ($existing) {
            $existing->delete();
            return response()->json(['ok' => true, 'bookmarked' => false]);
        }
        Bookmark::create(['user_id' => auth()->id(), 'anime_id' => $anime->id]);
        return response()->json(['ok' => true, 'bookmarked' => true]);
    }

    public function rate(Request $request, Anime $anime)
    {
        if (!auth()->check()) return response()->json(['ok' => false], 401);
        $data = $request->validate([
            'score' => 'required|integer|min:1|max:10',
            'review' => 'nullable|string|max:2000',
        ]);
        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'anime_id' => $anime->id],
            $data,
        );
        // Recompute average rating
        $avg = $anime->ratings()->avg('score');
        $anime->update(['rating' => round((float) $avg, 2)]);
        return response()->json(['ok' => true, 'rating' => $anime->rating]);
    }

    public function commentAnime(Request $request, Anime $anime)
    {
        return $this->storeComment($request, Anime::class, $anime->id);
    }

    public function commentEpisode(Request $request, Episode $episode)
    {
        return $this->storeComment($request, Episode::class, $episode->id);
    }

    private function storeComment(Request $request, string $type, int $id)
    {
        if (!auth()->check()) return response()->json(['ok' => false, 'message' => 'Login dulu'], 401);
        $user = auth()->user();

        // simple rate limit
        $recent = Comment::where('user_id', $user->id)->where('created_at', '>=', now()->subSeconds(15))->count();
        if ($recent >= 3) {
            return response()->json(['ok' => false, 'message' => 'Terlalu cepat, coba beberapa detik lagi.'], 429);
        }

        $data = $request->validate([
            'body' => 'required|string|max:2000',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        // anti-spam keyword filter (simple)
        $bad = ['http://', 'https://', 'www.'];
        $blocked = false;
        foreach ($bad as $b) {
            if (stripos($data['body'], $b) !== false) { $blocked = true; break; }
        }
        if ($blocked && !$user->isModerator()) {
            return response()->json(['ok' => false, 'message' => 'Komentar mengandung link, tidak diizinkan.'], 422);
        }

        $comment = Comment::create([
            'user_id' => $user->id,
            'commentable_type' => $type,
            'commentable_id' => $id,
            'parent_id' => $data['parent_id'] ?? null,
            'body' => e($data['body']),
            'status' => 'visible',
        ]);
        $comment->load('user');

        return response()->json([
            'ok' => true,
            'comment' => [
                'id' => $comment->id,
                'body' => $comment->body,
                'created' => $comment->created_at->diffForHumans(),
                'user' => [
                    'name' => $comment->user->name,
                    'avatar' => $comment->user->avatarUrl(),
                ],
                'parent_id' => $comment->parent_id,
            ],
        ]);
    }

    public function likeComment(Comment $comment)
    {
        if (!auth()->check()) return response()->json(['ok' => false], 401);
        $userId = auth()->id();
        $exists = \DB::table('comment_likes')->where(['user_id' => $userId, 'comment_id' => $comment->id])->exists();
        if ($exists) {
            \DB::table('comment_likes')->where(['user_id' => $userId, 'comment_id' => $comment->id])->delete();
            $comment->decrement('likes');
            $liked = false;
        } else {
            \DB::table('comment_likes')->insert(['user_id' => $userId, 'comment_id' => $comment->id]);
            $comment->increment('likes');
            $liked = true;
        }
        return response()->json(['ok' => true, 'liked' => $liked, 'likes' => $comment->fresh()->likes]);
    }
}
