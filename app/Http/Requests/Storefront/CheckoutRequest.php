<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/\D+/', '', (string) $this->input('customer_phone'));

        if (str_starts_with((string) $phone, '20')) {
            $phone = '0'.substr((string) $phone, 2);
        }

        $this->merge([
            'customer_phone' => $phone,
            'coupon_code' => filled($this->input('coupon_code')) ? strtoupper(trim((string) $this->input('coupon_code'))) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:3', 'max:80'],
            'customer_phone' => ['required', 'string', 'regex:/^01[0125][0-9]{8}$/'],
            'governorate_id' => ['required', 'integer', Rule::exists('governorates', 'id')->where('is_active', true)],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['required', 'string', 'min:10', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::in(['cod', 'instapay', 'fawry'])],
            'coupon_code' => ['nullable', 'string', 'max:32'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required' => 'اكتب اسمك عشان المندوب يعرف يوصل.',
            'customer_name.min' => 'الاسم قصير جدًا.',
            'customer_phone.required' => 'رقم الموبايل مطلوب.',
            'customer_phone.regex' => 'رقم الموبايل لازم يكون مصري وصحيح، مثال: 01012345678.',
            'governorate_id.required' => 'اختار المحافظة.',
            'governorate_id.exists' => 'المحافظة دي مش متاحة للشحن حاليًا.',
            'address.required' => 'اكتب العنوان بالتفصيل.',
            'address.min' => 'العنوان محتاج تفاصيل أكتر (الشارع، رقم العمارة، علامة مميزة).',
            'payment_method.required' => 'اختار طريقة الدفع.',
            'payment_method.in' => 'طريقة الدفع دي مش متاحة.',
        ];
    }
}
