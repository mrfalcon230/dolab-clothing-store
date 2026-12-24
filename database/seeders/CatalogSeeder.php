<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\StockMovementReason;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\StockMovement;
use App\Support\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = collect([
            ['name' => 'S', 'code' => 's', 'sort_order' => 1],
            ['name' => 'M', 'code' => 'm', 'sort_order' => 2],
            ['name' => 'L', 'code' => 'l', 'sort_order' => 3],
            ['name' => 'XL', 'code' => 'xl', 'sort_order' => 4],
            ['name' => 'XXL', 'code' => 'xxl', 'sort_order' => 5],
        ])->mapWithKeys(fn (array $size): array => [
            $size['code'] => Size::query()->create($size),
        ]);

        $colors = collect([
            ['name' => 'أسود', 'slug' => 'black', 'hex' => '#151515', 'sort_order' => 1],
            ['name' => 'أبيض', 'slug' => 'white', 'hex' => '#F5F1E8', 'sort_order' => 2],
            ['name' => 'بيج', 'slug' => 'beige', 'hex' => '#D8C3A5', 'sort_order' => 3],
            ['name' => 'كحلي', 'slug' => 'navy', 'hex' => '#22304A', 'sort_order' => 4],
            ['name' => 'طوبي', 'slug' => 'rust', 'hex' => '#B4552D', 'sort_order' => 5],
            ['name' => 'زيتي', 'slug' => 'olive', 'hex' => '#6E7A5A', 'sort_order' => 6],
            ['name' => 'رمادي', 'slug' => 'grey', 'hex' => '#8C8C8C', 'sort_order' => 7],
            ['name' => 'وردي', 'slug' => 'pink', 'hex' => '#D8A3A3', 'sort_order' => 8],
        ])->mapWithKeys(fn (array $color): array => [$color['slug'] => Color::query()->create($color)]);

        $categories = collect([
            ['name' => 'تيشيرتات', 'slug' => 't-shirts', 'tagline' => 'قطن مصري ١٠٠٪', 'image' => '/images/lifestyle/tees-rack.jpg', 'sort_order' => 1],
            ['name' => 'قمصان', 'slug' => 'shirts', 'tagline' => 'للدوام والخرج', 'image' => '/images/products/olive-shirt-1.jpg', 'sort_order' => 2],
            ['name' => 'جاكيتات', 'slug' => 'jackets', 'tagline' => 'للشتا', 'image' => '/images/products/bomber-jacket-1.jpg', 'sort_order' => 3],
            ['name' => 'بناطيل', 'slug' => 'trousers', 'tagline' => 'قصّة مريحة', 'image' => '/images/products/dark-jeans-1.jpg', 'sort_order' => 4],
        ])->mapWithKeys(fn (array $category): array => [
            $category['slug'] => Category::query()->create($category + ['is_active' => true]),
        ]);

        $catalog = [
            [
                'name' => 'تيشيرت «أصلي» بطبعة',
                'slug' => 'original-print-tee',
                'category' => 't-shirts',
                'tagline' => 'قطن مصري ٢٤٠ جرام',
                'price' => 450,
                'compare' => 600,
                'images' => ['products/original-tee-1', 'products/original-tee-2', 'lifestyle/tees-rack'],
                'colors' => ['beige' => [12, 8, 3, 0], 'black' => [6, 9, 4, 2]],
                'featured' => true,
                'fabric' => '١٠٠٪ قطن مصري، ٢٤٠ جرام',
                'care' => 'غسيل على ٣٠ درجة، ممنوع الكلور',
                'description' => 'تيشيرت قطن تقيل شوية، قصّة مستقيمة مش ضيقة، والطبعة سيلك سكرين بتعيش مع الغسيل. مصنوع في مصر من قطن طويل التيلة.',
            ],
            [
                'name' => 'تيشيرت أسود سادة',
                'slug' => 'plain-black-tee',
                'category' => 't-shirts',
                'tagline' => 'الأساسي اللي مش بيغيب',
                'price' => 390,
                'compare' => null,
                'images' => ['products/plain-black-tee-1', 'products/plain-black-tee-2', 'lifestyle/outfit-flatlay'],
                'colors' => ['black' => [10, 14, 8, 5, 2]],
                'featured' => true,
                'fabric' => '١٠٠٪ قطن، ٢٠٠ جرام',
                'care' => 'غسيل على ٣٠ درجة',
                'description' => 'التيشيرت الأسود اللي بتلبسه تحت أي حاجة. رقبة مستديرة مش بتتمطط، وطول مناسب إنه يتلبس برة البنطلون.',
            ],
            [
                'name' => 'تيشيرت بطبعة «٧٠٥»',
                'slug' => 'print-705-tee',
                'category' => 't-shirts',
                'tagline' => 'طبعة دائرية على الصدر',
                'price' => 420,
                'compare' => null,
                'images' => ['products/print-705-tee-1', 'products/print-705-tee-2', 'lifestyle/shop-window'],
                'colors' => ['black' => [4, 6, 0, 0], 'white' => [3, 5, 2, 1]],
                'featured' => true,
                'fabric' => '١٠٠٪ قطن، ٢٠٠ جرام',
                'care' => 'غسيل مقلوب على ٣٠ درجة',
                'description' => 'طبعة دائرية صغيرة على الصدر، هادية ومش صوتها عالي. القصّة أوفرسايز خفيف.',
            ],
            [
                'name' => 'تيشيرت بطبعة إيد',
                'slug' => 'hand-print-tee',
                'category' => 't-shirts',
                'tagline' => 'طبعة كبيرة على وش القماش',
                'price' => 440,
                'compare' => 560,
                'images' => ['products/hand-print-tee-1', 'products/hand-print-tee-2', 'lifestyle/tees-rack'],
                'colors' => ['black' => [5, 7, 4, 2], 'grey' => [2, 3, 1, 0]],
                'featured' => false,
                'fabric' => '١٠٠٪ قطن، ٢٢٠ جرام',
                'care' => 'غسيل مقلوب على ٣٠ درجة',
                'description' => 'تيشيرت بطبعة كبيرة على الصدر، قطن ٢٢٠ جرام ينفع لوحده أو تحت جاكيت.',
            ],
            [
                'name' => 'تيشيرت أبيض بيسيك',
                'slug' => 'white-basic-tee',
                'category' => 't-shirts',
                'tagline' => 'مقاس مظبوط',
                'price' => 350,
                'compare' => null,
                'images' => ['products/white-basic-tee-1', 'products/white-basic-tee-2', 'lifestyle/portrait'],
                'colors' => ['white' => [8, 10, 6, 4, 2], 'black' => [5, 7, 5, 3, 1]],
                'featured' => true,
                'fabric' => '١٠٠٪ قطن، ١٨٠ جرام',
                'care' => 'غسيل على ٣٠ درجة',
                'description' => 'التيشيرت الأبيض اللي بتشتريه تاني كل سنة. قطن خفيف مناسب للصيف المصري.',
            ],
            [
                'name' => 'قميص شامبري',
                'slug' => 'chambray-shirt',
                'category' => 'shirts',
                'tagline' => 'شامبري مغسول',
                'price' => 750,
                'compare' => 950,
                'images' => ['products/chambray-shirt-1', 'products/chambray-shirt-2', 'lifestyle/outfit-flatlay'],
                'colors' => ['navy' => [5, 7, 6, 3, 1], 'grey' => [2, 4, 3, 0]],
                'featured' => true,
                'fabric' => '١٠٠٪ قطن شامبري مغسول',
                'care' => 'غسيل على ٣٠ درجة، كوي متوسط',
                'description' => 'قميص شامبري خفيف ينفع لوحده أو فوق تيشيرت. الجيوب على الصدر بحجم مناسب للموبايل.',
            ],
            [
                'name' => 'قميص أخضر أوفرسايز',
                'slug' => 'olive-overshirt',
                'category' => 'shirts',
                'tagline' => 'ينفع جاكيت خفيف',
                'price' => 690,
                'compare' => null,
                'images' => ['products/olive-shirt-1', 'products/olive-shirt-2', 'lifestyle/tees-rack'],
                'colors' => ['olive' => [4, 6, 5, 2], 'beige' => [3, 3, 2, 0]],
                'featured' => false,
                'fabric' => 'قطن تويل',
                'care' => 'غسيل على ٣٠ درجة',
                'description' => 'أوفرشيرت قطن تويل، أزرار خشب، وينفع مفتوح فوق تيشيرت في الجو المتقلب.',
            ],
            [
                'name' => 'جاكيت بومبر طوبي',
                'slug' => 'bomber-jacket',
                'category' => 'jackets',
                'tagline' => 'القطعة اللي بتكمّل اللبس',
                'price' => 1290,
                'compare' => 1590,
                'images' => ['products/bomber-jacket-1', 'products/bomber-jacket-2', 'lifestyle/shopper'],
                'colors' => ['rust' => [3, 5, 4, 2, 0], 'black' => [2, 3, 2, 1]],
                'featured' => true,
                'fabric' => 'خارجي نايلون، حشو خفيف',
                'care' => 'غسيل جاف أو مسح بقطعة مبللة',
                'description' => 'بومبر خفيف بحشو بسيط، ينفع من أول الشتا لآخره. الجيوب بسحاب والقصّة مش ضيقة على الكتف.',
            ],
            [
                'name' => 'بنطلون جوجرز',
                'slug' => 'jogger-pants',
                'category' => 'trousers',
                'tagline' => 'قصّة ضيقة من تحت',
                'price' => 650,
                'compare' => 800,
                'images' => ['products/jogger-pants-1', 'products/jogger-pants-2', 'lifestyle/outfit-flatlay'],
                'colors' => ['pink' => [2, 3, 2, 0], 'grey' => [3, 4, 3, 1]],
                'featured' => false,
                'fabric' => 'قطن مخلوط',
                'care' => 'غسيل على ٣٠ درجة',
                'description' => 'جوجرز بحزام مطاطي ورباط، ينفع للبيت وللخروج. الجيبين فيهم سحاب.',
            ],
            [
                'name' => 'بنطلون جينز غامق',
                'slug' => 'dark-jeans',
                'category' => 'trousers',
                'tagline' => 'سترتش مريح',
                'price' => 980,
                'compare' => null,
                'images' => ['products/dark-jeans-1', 'products/dark-jeans-2', 'lifestyle/outfit-flatlay'],
                'colors' => ['navy' => [3, 5, 5, 3, 1], 'black' => [2, 4, 3, 2]],
                'featured' => true,
                'fabric' => '٩٨٪ قطن، ٢٪ إيلاستين',
                'care' => 'غسيل مقلوب على ٣٠ درجة',
                'description' => 'جينز غامق بقصّة مستقيمة، فيه سترتش خفيف يخليه مريح في القعدة والحركة.',
            ],
        ];

        foreach ($catalog as $index => $data) {
            $category = $categories[$data['category']];

            $product = Product::query()->create([
                'category_id' => $category->id,
                'name' => $data['name'],
                'slug' => $data['slug'],
                'tagline' => $data['tagline'],
                'description' => $data['description'],
                'price_minor' => Money::fromEgp($data['price']),
                'compare_at_price_minor' => $data['compare'] ? Money::fromEgp($data['compare']) : null,
                'images' => array_map(
                    fn (string $image): string => '/images/'.$image.'.jpg',
                    $data['images'],
                ),
                'fabric' => $data['fabric'],
                'care' => $data['care'],
                'is_active' => true,
                'is_featured' => $data['featured'],
                'sort_order' => $index,
            ]);

            foreach ($data['colors'] as $colorSlug => $stocks) {
                $color = $colors[$colorSlug];
                $sizeList = array_slice($sizes->values()->all(), 0, count($stocks));

                foreach ($sizeList as $position => $size) {
                    $stock = (int) $stocks[$position];

                    $variant = ProductVariant::query()->create([
                        'product_id' => $product->id,
                        'size_id' => $size->id,
                        'color_id' => $color->id,
                        'sku' => sprintf('DLB-%02d-%s-%s', $product->id, Str::upper($color->slug), Str::upper($size->code)),
                        'stock' => $stock,
                        'low_stock_threshold' => 3,
                    ]);

                    if ($stock > 0) {
                        StockMovement::query()->create([
                            'product_variant_id' => $variant->id,
                            'delta' => $stock,
                            'reason' => StockMovementReason::Seed,
                            'note' => 'مخزون افتتاحي',
                        ]);
                    }
                }
            }
        }
    }
}
