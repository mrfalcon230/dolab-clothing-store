<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CouponType;
use App\Models\Coupon;
use App\Models\User;
use App\Support\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,
            ShippingSeeder::class,
        ]);

        User::query()->updateOrCreate(
            ['email' => 'admin@dolab.test'],
            [
                'name' => 'مسؤول دولاب',
                'password' => Hash::make('password'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ],
        );

        Coupon::query()->updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'type' => CouponType::Percent,
                'value' => 10,
                'min_subtotal_minor' => Money::fromEgp(500),
                'max_uses' => 500,
                'used_count' => 0,
                'is_active' => true,
            ],
        );
    }
}
