<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenreAdminController extends Controller
{
    public function index(): View
    {
        $genres = Genre::orderBy('name')->paginate(50);
        return view('admin.genres.index', compact('genres'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:64|unique:genres,name']);
        Genre::create($data);
        return back()->with('success', 'Genre ditambah.');
    }

    public function update(Request $request, Genre $genre): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:64|unique:genres,name,' . $genre->id]);
        $genre->update($data);
        return back()->with('success', 'Genre diperbarui.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $genre->delete();
        return back()->with('success', 'Genre dihapus.');
    }
}
