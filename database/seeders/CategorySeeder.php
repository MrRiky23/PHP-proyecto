<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::factory()->count(50)->create();
        
        /*
        Category::create([
            "code" => "001",
            "name" => "Liquidos",
            "description" => "Todo tipo de producto liquido",
            "status" => "activo",
            "slug" => Str::uuid()
        ]);

        Category::create([
            "code" => "002",
            "name" => "Enlatados",
            "description" => "Todo tipo de producto enlatado",
            "status" => "activo",
            "slug" => Str::uuid()
        ]);

        Category::create([
            "code" => "003",
            "name" => "Sin Vencimiento",
            "description" => "Todo tipo de producto que no vence",
            "status" => "activo",
            "slug" => Str::uuid()
        ]);
        */
    }
}
