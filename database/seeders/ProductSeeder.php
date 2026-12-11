<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->count(50)->create();

        /*
        Product::create([
            "name" => "Agua Mineral 500ml",
            "category_id" => 1,
            "stock" => 120,
            "unit_price" => 1.50,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Jugo de Naranja 1L",
            "category_id" => 1,
            "stock" => 65,
            "unit_price" => 3.25,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Aceite Vegetal 900ml",
            "category_id" => 1,
            "stock" => 40,
            "unit_price" => 4.80,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Refresco Cola 2L",
            "category_id" => 1,
            "stock" => 85,
            "unit_price" => 2.90,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Atún en Aceite 170g",
            "category_id" => 2,
            "stock" => 95,
            "unit_price" => 2.40,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Maíz Dulce en Lata 340g",
            "category_id" => 2,
            "stock" => 50,
            "unit_price" => 1.95,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Sardinas en Tomate 155g",
            "category_id" => 2,
            "stock" => 70,
            "unit_price" => 1.75,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Sal de Mesa 1kg",
            "category_id" => 3,
            "stock" => 150,
            "unit_price" => 1.10,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Azúcar Blanca 1kg",
            "category_id" => 3,
            "stock" => 110,
            "unit_price" => 1.85,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Product::create([
            "name" => "Vinagre Blanco 500ml",
            "category_id" => 3,
            "stock" => 30,
            "unit_price" => 2.15,
            "state" => "inactive",
            "slug" => Str::uuid()
        ]);
        */
    }
}
