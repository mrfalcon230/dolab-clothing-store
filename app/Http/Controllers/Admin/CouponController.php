<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\CouponType;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index(): View
    {
        return view('admin.coupons.index', [
            'coupons' => Coupon::query()->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', ['coupon' => new Coupon(['is_active' => true, 'type' => CouponType::Percent])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Coupon::create($this->payload($request));

        return redirect()->route('admin.coupons.index')->with('status', 'تم إنشاء الكوبون.');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', ['coupon' => $coupon]);
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->payload($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('status', 'تم تحديث الكوبون.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return redirect()->route('admin.coupons.index')->with('status', 'تم حذف الكوبون.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request, ?Coupon $coupon = null): array
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type' => ['required', Rule::enum(CouponType::class)],
            'value' => ['required', 'integer', 'min:1', 'max:100000'],
            'min_subtotal' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'code.required' => 'اكتب كود الكوبون.',
            'code.unique' => 'الكود ده موجود بالفعل.',
            'value.required' => 'اكتب قيمة الخصم.',
            'expires_at.after' => 'تاريخ الانتهاء لازم يكون في المستقبل.',
        ]);

        $isPercent = $validated['type'] === CouponType::Percent->value;

        return [
            'code' => strtoupper($validated['code']),
            'type' => $validated['type'],
            'value' => $isPercent ? (int) $validated['value'] : Money::fromEgp((float) $validated['value'])->minor,
            'min_subtotal_minor' => filled($validated['min_subtotal'] ?? null)
                ? Money::fromEgp((float) $validated['min_subtotal'])
                : null,
            'max_uses' => $validated['max_uses'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
