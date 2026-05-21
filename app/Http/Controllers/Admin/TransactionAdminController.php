<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionAdminController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::with('user', 'plan');
        if ($request->filled('status')) $query->where('status', $request->string('status'));
        if ($request->filled('gateway')) $query->where('gateway', $request->string('gateway'));
        $transactions = $query->latest()->paginate(25)->withQueryString();
        return view('admin.transactions.index', compact('transactions'));
    }

    public function markPaid(Transaction $transaction): RedirectResponse
    {
        $transaction->update(['status' => 'paid', 'paid_at' => now()]);
        $user = $transaction->user;
        if ($user) {
            $plan = $transaction->plan;
            $start = ($user->premium_until && $user->premium_until->isFuture()) ? $user->premium_until : now();
            $user->update([
                'is_premium' => true,
                'premium_until' => $start->copy()->addDays($plan->duration_days),
            ]);
        }
        return back()->with('success', 'Transaksi ditandai lunas dan premium diaktifkan.');
    }
}
