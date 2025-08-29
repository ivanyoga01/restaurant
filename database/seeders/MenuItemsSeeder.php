<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemsSeeder extends Seeder
{
  public function run()
  {
    $menuItems = [
      [
        'name' => 'Sapi Lada Hitam',
        'description' => 'Daging sapi pilihan dengan saus lada hitam khas, kentang tumbuk, dan sayuran segar.',
        'price' => 185000,
        'image' => 'menu_images/photo-1544025162-d76694265947.avif',
        'is_featured' => true
      ],
      [
        'name' => 'Mie Aceh Spesial',
        'description' => 'Mie kuning tebal dengan bumbu rempah khas Aceh dan daging kambing pilihan.',
        'price' => 75000,
        'image' => 'menu_images/photo-1565557623262-b51c2513a641.avif',
        'is_featured' => true
      ],
      [
        'name' => 'Seafood Rasa Padang',
        'description' => 'Aneka seafood segar dengan bumbu padang yang kaya rempah.',
        'price' => 220000,
        'image' => 'menu_images/premium_photo-1668143363099-1d9e04d4a3f7.avif',
        'is_featured' => true
      ],
      [
        'name' => 'Es Campur Spesial',
        'description' => 'Campuran buah segar, cincau, kolang-kaling, dan sirup dengan santan kental.',
        'price' => 45000,
        'image' => 'menu_images/photo-1563805042-7684c019e1cb.avif',
        'is_featured' => true
      ]
    ];

    foreach ($menuItems as $item) {
      MenuItem::create($item);
    }
  }
}
