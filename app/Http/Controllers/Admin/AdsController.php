<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class AdsController extends Controller
{
    public function index(): View
    {
        $ads = Ad::orderBy('slot')->paginate(50);
        return view('admin.ads.index', compact('ads'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        Ad::create($data);
        Cache::forget('active_ads');
        return back()->with('success', 'Iklan ditambah.');
    }

    public function update(Request $request, Ad $ad): RedirectResponse
    {
        $ad->update($this->validateData($request));
        Cache::forget('active_ads');
        return back()->with('success', 'Iklan diperbarui.');
    }

    public function destroy(Ad $ad): RedirectResponse
    {
        $ad->delete();
        Cache::forget('active_ads');
        return back()->with('success', 'Iklan dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slot' => 'required|in:header_top,sidebar,player_above,player_below,popunder,video_pre,custom_script',
            'content' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        return $data;
    }
}
