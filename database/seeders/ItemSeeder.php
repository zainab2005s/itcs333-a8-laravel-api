<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Keyboard', 'price' => 12.50, 'stock' => 10],
            ['name' => 'Mouse',    'price' => 6.00,  'stock' => 25],
            ['name' => 'Monitor',  'price' => 89.90, 'stock' => 5],
            ['name' => 'Headset',  'price' => 18.75, 'stock' => 8],
            ['name' => 'Webcam',   'price' => 22.00, 'stock' => 0],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
