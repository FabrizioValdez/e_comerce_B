<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Laptops (category_id: 1)
            [
                'category_id' => 1,
                'name' => 'MacBook Pro 14" M3',
                'slug' => 'macbook-pro-14-m3',
                'description' => 'Chip M3, 16GB RAM, 512GB SSD, Pantalla Liquid Retina XDR',
                'price' => 1999.99,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Dell XPS 15',
                'slug' => 'dell-xps-15',
                'description' => 'Intel Core i7, 32GB RAM, 1TB SSD, NVIDIA RTX 4050',
                'price' => 1599.99,
                'stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Lenovo ThinkPad X1 Carbon',
                'slug' => 'lenovo-thinkpad-x1-carbon',
                'description' => 'Intel Core i5, 16GB RAM, 512GB SSD, Pantalla 14"',
                'price' => 1299.99,
                'stock' => 8,
                'is_active' => true,
            ],

            // Mouse (category_id: 2)
            [
                'category_id' => 2,
                'name' => 'Logitech MX Master 3S',
                'slug' => 'logitech-mx-master-3s',
                'description' => 'Mouse inalámbrico ergonómico, sensor 8000 DPI, USB-C',
                'price' => 99.99,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Razer DeathAdder V3 Pro',
                'slug' => 'razer-deathadder-v3-pro',
                'description' => 'Mouse gaming inalámbrico, 30K DPI, 63g peso ligero',
                'price' => 149.99,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'SteelSeries Rival 3',
                'slug' => 'steelseries-rival-3',
                'description' => 'Mouse gaming alámbrico, 8500 DPI, RGB',
                'price' => 39.99,
                'stock' => 100,
                'is_active' => true,
            ],

            // Teclados (category_id: 3)
            [
                'category_id' => 3,
                'name' => 'Keychron K2',
                'slug' => 'keychron-k2',
                'description' => 'Teclado mecánico inalámbdrico, switches brown, RGB',
                'price' => 79.99,
                'stock' => 45,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Corsair K70 RGB Pro',
                'slug' => 'corsair-k70-rgb-pro',
                'description' => 'Teclado gaming mecánico, switches MX Red, RGB per-key',
                'price' => 169.99,
                'stock' => 25,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Logitech MX Keys',
                'slug' => 'logitech-mx-keys',
                'description' => 'Teclado inalámbrico de membrana, retroiluminado',
                'price' => 119.99,
                'stock' => 35,
                'is_active' => true,
            ],

            // Monitores (category_id: 4)
            [
                'category_id' => 4,
                'name' => 'LG UltraGear 27" 144Hz',
                'slug' => 'lg-ultragear-27-144hz',
                'description' => 'Monitor gaming 27", 144Hz, 1ms, IPS, NVIDIA G-Sync',
                'price' => 399.99,
                'stock' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Samsung Odyssey G7 32"',
                'slug' => 'samsung-odyssey-g7-32',
                'description' => 'Monitor curvo gaming 32", 240Hz, 1ms, QLED',
                'price' => 799.99,
                'stock' => 12,
                'is_active' => true,
            ],

            // Auriculares (category_id: 5)
            [
                'category_id' => 5,
                'name' => 'Sony WH-1000XM5',
                'slug' => 'sony-wh-1000xm5',
                'description' => 'Auriculares noise cancelling, 30h batería, multipunto',
                'price' => 349.99,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'HyperX Cloud II',
                'slug' => 'hyperx-cloud-ii',
                'description' => 'Auriculares gaming 7.1 surround, micrófono desmontable',
                'price' => 69.99,
                'stock' => 80,
                'is_active' => true,
            ],

            // Cámaras Web (category_id: 6)
            [
                'category_id' => 6,
                'name' => 'Logitech C920s Pro HD',
                'slug' => 'logitech-c920s-pro-hd',
                'description' => 'Cámara web 1080p, autofocus, corrección de luz',
                'price' => 79.99,
                'stock' => 60,
                'is_active' => true,
            ],
            [
                'category_id' => 6,
                'name' => 'Razer Kiyo Pro',
                'slug' => 'razer-kiyo-pro',
                'description' => 'Cámara web 1080p 60fps, HDR, autofocus',
                'price' => 199.99,
                'stock' => 25,
                'is_active' => true,
            ],

            // Discos Duros (category_id: 7)
            [
                'category_id' => 7,
                'name' => 'Samsung T7 Shield 1TB',
                'slug' => 'samsung-t7-shield-1tb',
                'description' => 'SSD externo USB 3.2, 1050MB/s, resistente agua/polvo',
                'price' => 129.99,
                'stock' => 55,
                'is_active' => true,
            ],
            [
                'category_id' => 7,
                'name' => 'WD Black P50 2TB',
                'slug' => 'wd-black-p50-2tb',
                'description' => 'SSD gaming externo, 2000MB/s, USB-C',
                'price' => 249.99,
                'stock' => 30,
                'is_active' => true,
            ],

            // Accesorios (category_id: 8)
            [
                'category_id' => 8,
                'name' => 'Cable USB-C 100W',
                'slug' => 'cable-usb-c-100w',
                'description' => 'Cable de carga rápida 100W, 2m, datos 10Gbps',
                'price' => 24.99,
                'stock' => 200,
                'is_active' => true,
            ],
            [
                'category_id' => 8,
                'name' => 'Hub USB-C 7 en 1',
                'slug' => 'hub-usb-c-7-en-1',
                'description' => 'Hub HDMI 4K, USB 3.0, SD/microSD, PD 100W',
                'price' => 49.99,
                'stock' => 75,
                'is_active' => true,
            ],
            [
                'category_id' => 8,
                'name' => 'Soporte Laptop Ergonómico',
                'slug' => 'soporte-laptop-ergonomico',
                'description' => 'Soporte de aluminio regulable, disipador de calor',
                'price' => 39.99,
                'stock' => 90,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
