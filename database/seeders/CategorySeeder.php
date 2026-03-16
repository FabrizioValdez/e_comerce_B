<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Laptops',
                'slug' => 'laptops',
                'description' => 'Computadoras portátiles de última generación',
            ],
            [
                'name' => 'Mouse',
                'slug' => 'mouse',
                'description' => 'Mouse alámbricos e inalámbricos',
            ],
            [
                'name' => 'Teclados',
                'slug' => 'teclados',
                'description' => 'Teclados mecánicos y de membrana',
            ],
            [
                'name' => 'Monitores',
                'slug' => 'monitores',
                'description' => 'Monitores para gaming y trabajo',
            ],
            [
                'name' => 'Auriculares',
                'slug' => 'auriculares',
                'description' => 'Auriculares con micrófono y sonido surround',
            ],
            [
                'name' => 'Cámaras Web',
                'slug' => 'camaras-web',
                'description' => 'Cámaras HD para videollamadas',
            ],
            [
                'name' => 'Discos Duros',
                'slug' => 'discos-duros',
                'description' => 'SSD y HDD externos',
            ],
            [
                'name' => 'Accesorios',
                'slug' => 'accesorios',
                'description' => 'Cables, adaptadores y otros accesorios',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
