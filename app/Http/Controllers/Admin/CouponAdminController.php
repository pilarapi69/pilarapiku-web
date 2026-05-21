<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponAdminController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::with('plan')->latest()->paginate(25);
        $plans = Plan::orderBy('name')->get();
        return view('admin.coupons.index', compact('coupons', 'plans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => 'required|string|max:32|unique:coupons,code',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'plan_id' => 'nullable|exists:plans,id',
            'max_uses' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
        ]);
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = true;
        Coupon::create($data);
        return back()->with('success', 'Kupon ditambah.');
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $data = $request->validate([
            'type' => 'required|in:percent,fixed',
            'value' => 'required|numeric|min:0',
            'plan_id' => 'nullable|exists:plans,id',
            'max_uses' => 'nullable|integer|min:0',
            'expires_at' => 'nullable|date',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $coupon->update($data);
        return back()->with('success', 'Kupon diperbarui.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();
        return back()->with('success', 'Kupon dihapus.');
    }
}
