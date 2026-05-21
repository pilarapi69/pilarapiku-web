<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anime;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class SliderAdminController extends Controller
{
    public function index(): View
    {
        $sliders = Slider::with('anime')->orderBy('sort_order')->get();
        $animes = Anime::orderBy('title')->get(['id', 'title']);
        return view('admin.sliders.index', compact('sliders', 'animes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('sliders', 'public');
        }
        unset($data['image_file']);
        Slider::create($data);
        Cache::forget('home.sliders');
        return back()->with('success', 'Slider ditambah.');
    }

    public function update(Request $request, Slider $slider): RedirectResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('sliders', 'public');
        }
        unset($data['image_file']);
        $slider->update($data);
        Cache::forget('home.sliders');
        return back()->with('success', 'Slider diperbarui.');
    }

    public function destroy(Slider $slider): RedirectResponse
    {
        $slider->delete();
        Cache::forget('home.sliders');
        return back()->with('success', 'Slider dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'anime_id' => 'nullable|exists:animes,id',
            'title' => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:200',
            'image_url' => 'nullable|url',
            'image_file' => 'nullable|image|max:5000',
            'link' => 'nullable|string|max:200',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        if (!empty($data['image_url']) && empty($data['image_file'])) {
            $data['image'] = $data['image_url'];
        }
        unset($data['image_url']);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        return $data;
    }
}
