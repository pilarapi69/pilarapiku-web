<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Plan;
use App\Models\Transaction;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PremiumController extends Controller
{
    public function __construct(private PaymentManager $payments) {}

    public function plans(): View
    {
        $plans = Plan::where('is_active', true)->orderBy('sort_order')->get();
        return view('premium.plans', [
            'plans' => $plans,
            'gateways' => $this->payments->available(),
        ]);
    }

    public function checkout(Request $request, Plan $plan): View
    {
        return view('premium.checkout', [
            'plan' => $plan,
            'gateways' => $this->payments->available(),
        ]);
    }

    public function pay(Request $request, Plan $plan)
    {
        $data = $request->validate([
            'gateway' => 'required|in:midtrans,stripe,paypal,xendit',
            'coupon' => 'nullable|string|max:32',
        ]);

        $amount = (float) $plan->price;
        $coupon = null;
        if (!empty($data['coupon'])) {
            $coupon = Coupon::where('code', $data['coupon'])->first();
            if ($coupon && $coupon->isValid() && (!$coupon->plan_id || $coupon->plan_id === $plan->id)) {
                $amount = $coupon->apply($amount);
                $coupon->increment('used_count');
            } else {
                return back()->withErrors(['coupon' => 'Kupon tidak valid atau sudah kadaluarsa.']);
            }
        }

        $tx = Transaction::create([
            'code' => 'TX-' . strtoupper(Str::random(10)),
            'user_id' => $request->user()->id,
            'plan_id' => $plan->id,
            'coupon_id' => $coupon?->id,
            'gateway' => $data['gateway'],
            'amount' => $amount,
            'currency' => $plan->currency,
            'status' => 'pending',
        ]);

        $gateway = $this->payments->gateway($data['gateway']);
        $checkout = $gateway->createCheckout($tx);

        $tx->update(['payload' => $checkout['payload']]);

        if (!empty($checkout['redirect_url'])) {
            return redirect()->away($checkout['redirect_url']);
        }

        $error = $checkout['payload']['error'] ?? 'Gagal memulai pembayaran.';
        return back()->with('warning', $error);
    }

    public function success(Request $request, string $code): View
    {
        $tx = Transaction::where('code', $code)->where('user_id', $request->user()->id)->firstOrFail();
        return view('premium.success', compact('tx'));
    }

    public function cancel(Request $request, string $code): View
    {
        $tx = Transaction::where('code', $code)->where('user_id', $request->user()->id)->firstOrFail();
        return view('premium.cancel', compact('tx'));
    }

    public function webhook(Request $request, string $gateway)
    {
        try {
            $svc = $this->payments->gateway($gateway);
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'message' => 'unknown gateway'], 404);
        }
        $tx = $svc->handleCallback($request->all(), $request->headers->all());
        if ($tx && $tx->status === 'paid') {
            $user = $tx->user;
            if ($user) {
                $plan = $tx->plan;
                $start = ($user->premium_until && $user->premium_until->isFuture()) ? $user->premium_until : now();
                $user->update([
                    'is_premium' => true,
                    'premium_until' => $start->copy()->addDays($plan->duration_days),
                ]);
            }
        }
        return response()->json(['ok' => true]);
    }
}
