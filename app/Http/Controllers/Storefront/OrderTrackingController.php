<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Payments\PaymentManager;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class OrderTrackingController extends Controller
{
    public function index(): View
    {
        return view('orders.track');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'number' => ['required', 'string', 'max:32'],
        ], [
            'number.required' => 'اكتب رقم الأوردر.',
        ]);

        // Order numbers are short, so the lookup is rate limited to make
        // guessing somebody else's order impractical.
        $key = 'track:'.($request->ip() ?? 'unknown');
        if (RateLimiter::tooManyAttempts($key, 15)) {
            return back()->withErrors([
                'number' => 'محاولات كتير. استنى دقيقة وجرّب تاني.',
            ]);
        }
        RateLimiter::hit($key, 60);

        $number = strtoupper(trim((string) $validated['number']));
        $order = Order::query()->where('number', $number)->first();

        if ($order === null) {
            return back()->withErrors(['number' => 'مفيش أوردر بالرقم ده. راجع الرقم أو كلّمنا على واتساب.'])->withInput();
        }

        return redirect()->route('orders.track.show', ['number' => $order->number]);
    }

    public function show(string $number, PaymentManager $payments): View
    {
        $order = Order::query()
            ->where('number', strtoupper($number))
            ->with(['items', 'events'])
            ->firstOrFail();

        return view('orders.track', [
            'order' => $order,
            'gateway' => $payments->driver($order->payment_method),
        ]);
    }
}
