<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Product::query()
            ->active()
            ->featured()
            ->withCatalog()
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $newest = Product::query()
            ->active()
            ->withCatalog()
            ->latest()
            ->take(4)
            ->get();

        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->get();

        $matrixProduct = Product::query()
            ->active()
            ->withCatalog()
            ->where('slug', 'original-print-tee')
            ->first() ?? $featured->first();

        return view('home', [
            'featured' => $featured,
            'variantCount' => ProductVariant::query()->where('stock', '>', 0)->count(),
            'newest' => $newest,
            'categories' => $categories,
            'matrixProduct' => $matrixProduct,
        ]);
    }
}
