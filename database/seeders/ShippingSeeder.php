<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Governorate;
use App\Support\Money;
use Illuminate\Database\Seeder;

class ShippingSeeder extends Seeder
{
    /**
     * Shipping rates by governorate, in EGP. Cairo, Giza and Alexandria are
     * cheapest because the courier network is densest there; Sinai, the Red
     * Sea and the New Valley cost the most and take longer.
     */
    public function run(): void
    {
        $rates = [
            ['القاهرة', 45, 0, 2],
            ['الجيزة', 45, 0, 2],
            ['الإسكندرية', 55, 0, 2],
            ['القليوبية', 50, 10, 2],
            ['الدقهلية', 60, 15, 3],
            ['الشرقية', 60, 15, 3],
            ['الغربية', 60, 15, 3],
            ['المنوفية', 60, 15, 3],
            ['البحيرة', 65, 15, 3],
            ['كفر الشيخ', 65, 15, 3],
            ['دمياط', 65, 15, 3],
            ['بورسعيد', 70, 15, 3],
            ['الإسماعيلية', 70, 15, 3],
            ['السويس', 70, 15, 3],
            ['الفيوم', 70, 15, 3],
            ['بني سويف', 70, 15, 4],
            ['المنيا', 75, 15, 4],
            ['أسيوط', 80, 15, 4],
            ['سوهاج', 85, 15, 4],
            ['قنا', 90, 15, 5],
            ['الأقصر', 90, 15, 5],
            ['أسوان', 100, 20, 5],
            ['البحر الأحمر', 110, 20, 5],
            ['الوادي الجديد', 110, 20, 5],
            ['مطروح', 100, 20, 5],
            ['شمال سيناء', 110, 20, 5],
            ['جنوب سيناء', 120, 20, 6],
        ];

        foreach ($rates as $index => [$name, $shipping, $codFee, $days]) {
            Governorate::query()->create([
                'name' => $name,
                'shipping_minor' => Money::fromEgp($shipping),
                'cod_fee_minor' => Money::fromEgp($codFee),
                'delivery_days' => $days,
                'sort_order' => $index,
                'is_active' => true,
            ]);
        }
    }
}
