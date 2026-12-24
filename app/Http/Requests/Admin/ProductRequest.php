<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('price')) {
            $this->merge(['price' => (float) $this->input('price')]);
        }
        if ($this->filled('compare_at_price')) {
            $this->merge(['compare_at_price' => (float) $this->input('compare_at_price')]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'slug' => ['nullable', 'string', 'max:140', Rule::unique('products', 'slug')->ignore($productId)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'compare_at_price' => ['nullable', 'numeric', 'min:0', 'max:1000000', 'gt:price'],
            'fabric' => ['nullable', 'string', 'max:120'],
            'care' => ['nullable', 'string', 'max:120'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'existing_images' => ['nullable', 'array'],
            'existing_images.*' => ['string', 'max:255'],
            'uploads' => ['nullable', 'array', 'max:6'],
            'uploads.*' => ['image', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'اكتب اسم المنتج.',
            'category_id.required' => 'اختار القسم.',
            'price.required' => 'اكتب السعر.',
            'price.min' => 'السعر مينفعش يكون سالب.',
            'compare_at_price.gt' => 'سعر المقارنة لازم يكون أكبر من سعر البيع.',
            'uploads.*.image' => 'الملف لازم يكون صورة.',
            'uploads.*.max' => 'أقصى حجم للصورة ٤ ميجا.',
        ];
    }
}
