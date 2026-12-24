<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());

        $products = Product::query()
            ->with('category')
            ->withSum('variants as stock_total', 'stock')
            ->withCount('variants')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($inner) => $inner
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%"));
            })
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'price_minor' => Money::fromEgp(0)]),
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->payload($request));

        return redirect()
            ->route('admin.products.stock', $product)
            ->with('status', 'تم إنشاء المنتج. ضيف المخزون لكل مقاس ولون من الجدول تحت.');
    }

    public function edit(Product $product): View
    {
        $product->load('variants');

        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->ordered()->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->payload($request, $product));

        return redirect()->route('admin.products.index')->with('status', 'تم تحديث المنتج.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'تم حذف المنتج.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ProductRequest $request, ?Product $product = null): array
    {
        $validated = $request->validated();

        $images = collect($validated['existing_images'] ?? [])
            ->merge($product?->images ?? [])
            ->unique()
            ->values()
            ->all();

        if ($request->hasFile('uploads')) {
            foreach ($request->file('uploads') as $file) {
                $images[] = Storage::disk('public')->url($file->store('products', 'public'));
            }
        }

        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $validated['slug'] ?? null,
            'tagline' => $validated['tagline'] ?? null,
            'description' => $validated['description'] ?? null,
            'price_minor' => $validated['price'],
            'compare_at_price_minor' => $validated['compare_at_price'] ?? null,
            'fabric' => $validated['fabric'] ?? null,
            'care' => $validated['care'] ?? null,
            'images' => array_values(array_filter($images)),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ];
    }
}
