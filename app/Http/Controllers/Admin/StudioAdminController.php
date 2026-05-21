<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Studio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudioAdminController extends Controller
{
    public function index(): View
    {
        $studios = Studio::orderBy('name')->paginate(50);
        return view('admin.studios.index', compact('studios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:120|unique:studios,name']);
        Studio::create($data);
        return back()->with('success', 'Studio ditambah.');
    }

    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $data = $request->validate(['name' => 'required|string|max:120|unique:studios,name,' . $studio->id]);
        $studio->update($data);
        return back()->with('success', 'Studio diperbarui.');
    }

    public function destroy(Studio $studio): RedirectResponse
    {
        $studio->delete();
        return back()->with('success', 'Studio dihapus.');
    }
}
