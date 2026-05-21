<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();
        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(fn($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
        }
        if ($request->filled('role')) {
            $query->where('role', $request->string('role'));
        }
        $users = $query->latest()->paginate(25)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role' => 'required|in:user,moderator,admin',
            'is_banned' => 'nullable|boolean',
            'is_premium' => 'nullable|boolean',
            'premium_until' => 'nullable|date',
        ]);
        $data['is_banned'] = (bool) ($data['is_banned'] ?? false);
        $data['is_premium'] = (bool) ($data['is_premium'] ?? false);
        $user->update($data);
        return back()->with('success', 'User diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('warning', 'Tidak dapat menghapus akun admin.');
        }
        $user->delete();
        return back()->with('success', 'User dihapus.');
    }
}
