<?php

declare(strict_types=1);

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'variant_id.required' => 'اختار المقاس واللون الأول.',
            'variant_id.exists' => 'التركيبة دي مش موجودة.',
            'quantity.min' => 'الكمية لازم تكون قطعة واحدة على الأقل.',
            'quantity.max' => 'أقصى كمية للقطعة الواحدة ١٠.',
        ];
    }
}
