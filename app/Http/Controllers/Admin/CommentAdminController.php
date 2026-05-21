<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = Comment::with('user');
        if ($request->filled('status')) $query->where('status', $request->string('status'));
        $comments = $query->latest()->paginate(25)->withQueryString();
        return view('admin.comments.index', compact('comments'));
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate(['status' => 'required|in:visible,pending,hidden']);
        $comment->update($data);
        return back()->with('success', 'Komentar diperbarui.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();
        return back()->with('success', 'Komentar dihapus.');
    }
}
