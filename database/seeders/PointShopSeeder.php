<?php

namespace Database\Seeders;

use App\Models\PointShopItem;
use Illuminate\Database\Seeder;

class PointShopSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Voucher Otomatis (Akan masuk ke UserVoucher saat di-redeem)
            [
                'name' => 'Voucher Diskon 10000',
                'points_required' => 20,
                'stock' => 100,
                'description' => 'Voucher potongan harga senilai Rp 10.000 untuk laundry berikutnya.'
            ],
            [
                'name' => 'Voucher Diskon 3000',
                'points_required' => 5,
                'stock' => 50,
                'description' => 'Voucher potongan harga senilai Rp 3.000 (Lebih hemat poin!).'
            ],
        ];

        foreach ($items as $i) {
            PointShopItem::create($i);
        }
    }
}
