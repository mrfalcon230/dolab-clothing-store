<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Size;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Categories, sizes and colours: the small tables everything else hangs off.
 */
class TaxonomyController extends Controller
{
    public function index(): View
    {
        return view('admin.taxonomy.index', [
            'categories' => Category::query()->ordered()->withCount('products')->get(),
            'sizes' => Size::query()->ordered()->withCount('variants')->get(),
            'colors' => Color::query()->ordered()->withCount('variants')->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], ['name.required' => 'اكتب اسم القسم.']);

        Category::create($validated + ['is_active' => true]);

        return back()->with('status', 'تم إضافة القسم.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'tagline' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $category->update($validated + ['is_active' => $request->boolean('is_active')]);

        return back()->with('status', 'تم تحديث القسم.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'القسم فيه منتجات. انقلها الأول أو احذفها.']);
        }

        $category->delete();

        return back()->with('status', 'تم حذف القسم.');
    }

    public function storeSize(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:12'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], ['name.required' => 'اكتب اسم المقاس.']);

        Size::create($validated);

        return back()->with('status', 'تم إضافة المقاس.');
    }

    public function destroySize(Size $size): RedirectResponse
    {
        if ($size->variants()->exists()) {
            return back()->withErrors(['size' => 'المقاس مستخدم في مخزون منتجات.']);
        }

        $size->delete();

        return back()->with('status', 'تم حذف المقاس.');
    }

    public function storeColor(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:30'],
            'hex' => ['required', 'string', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'name.required' => 'اكتب اسم اللون.',
            'hex.regex' => 'كود اللون لازم يكون زي #B4502A.',
        ]);

        Color::create($validated);

        return back()->with('status', 'تم إضافة اللون.');
    }

    public function destroyColor(Color $color): RedirectResponse
    {
        if ($color->variants()->exists()) {
            return back()->withErrors(['color' => 'اللون مستخدم في مخزون منتجات.']);
        }

        $color->delete();

        return back()->with('status', 'تم حذف اللون.');
    }
}
