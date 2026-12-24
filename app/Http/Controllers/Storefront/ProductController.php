<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use App\Queries\ProductQuery;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->toString() ?: null,
            'category' => $request->string('category')->toString() ?: null,
            'sizes' => array_values((array) $request->input('sizes', [])),
            'colors' => array_values((array) $request->input('colors', [])),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'on_sale' => $request->boolean('on_sale'),
            'sort' => $request->string('sort')->toString() ?: 'featured',
        ];

        $products = ProductQuery::apply($filters)->paginate(12)->withQueryString();

        return view('products.index', [
            'products' => $products,
            'filters' => $filters,
            'categories' => Category::query()->active()->ordered()->withCount(['products' => fn ($query) => $query->where('is_active', true)])->get(),
            'sizes' => Size::query()->ordered()->get(),
            'colors' => Color::query()->ordered()->get(),
            'activeCategory' => $filters['category']
                ? Category::query()->where('slug', $filters['category'])->first()
                : null,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'variants.color', 'variants.size']);

        $related = Product::query()
            ->active()
            ->withCatalog()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->take(4)
            ->get();

        return view('products.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }
}
