<?php

namespace Database\Seeders;

use App\Models\Autor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AutorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Autor::create([
            "nombre" => "Gabriel",
            "apellido" => "García Márquez",
            "nacionalidad" => "Colombiana",
            "fecha_nacimiento" => "1927-03-06",
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);

        Autor::create([
            "nombre" => "Isabel",
            "apellido" => "Allende",
            "nacionalidad" => "Chilena",
            "fecha_nacimiento" => "1942-08-02",
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);

        Autor::create([
            "nombre" => "Julio",
            "apellido" => "Cortázar",
            "nacionalidad" => "Argentina",
            "fecha_nacimiento" => "1914-08-26",
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);
    }
}
