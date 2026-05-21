<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanAdminController extends Controller
{
    public function index(): View
    {
        $plans = Plan::orderBy('sort_order')->paginate(20);
        return view('admin.plans.index', compact('plans'));
    }

    public function create(): View
    {
        return view('admin.plans.form', ['plan' => new Plan(['currency' => 'IDR', 'duration_days' => 30, 'is_active' => true])]);
    }

    public function edit(Plan $plan): View
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function store(Request $request): RedirectResponse
    {
        $plan = Plan::create($this->validateData($request));
        return redirect()->route('admin.plans.index')->with('success', 'Plan dibuat.');
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $plan->update($this->validateData($request));
        return redirect()->route('admin.plans.index')->with('success', 'Plan diperbarui.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        $plan->delete();
        return back()->with('success', 'Plan dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:8',
            'duration_days' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        if (!empty($data['features'])) {
            $data['features'] = array_values(array_filter(array_map('trim', explode("\n", $data['features']))));
        }
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        return $data;
    }
}
