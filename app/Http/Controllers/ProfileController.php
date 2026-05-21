<?php

namespace App\Http\Controllers;

use App\Models\WatchHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();
        $history = WatchHistory::with(['anime', 'episode'])->where('user_id', $user->id)->latest('updated_at')->limit(20)->get();
        $bookmarks = $user->bookmarkedAnimes()->limit(12)->get();
        return view('profile.show', compact('user', 'history', 'bookmarks'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:64',
            'username' => ['nullable', 'string', 'max:32', 'alpha_dash', 'unique:users,username,' . $user->id],
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);
        $user = auth()->user();
        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }
        $user->update(['password' => $data['password']]);
        return back()->with('success', 'Password berhasil diubah.');
    }

    public function history(): View
    {
        $history = WatchHistory::with(['anime', 'episode'])->where('user_id', auth()->id())->latest('updated_at')->paginate(24);
        return view('profile.history', compact('history'));
    }

    public function bookmarks(): View
    {
        $bookmarks = auth()->user()->bookmarkedAnimes()->paginate(24);
        return view('profile.bookmarks', compact('bookmarks'));
    }
}
