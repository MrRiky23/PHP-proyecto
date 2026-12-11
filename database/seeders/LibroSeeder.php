<?php

namespace Database\Seeders;

use App\Models\Libro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LibroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Libro::create([
            "titulo" => "Cien años de soledad",
            "isbn" => "978-0307474728",
            "autor_id" => 1,
            "sinopsis" => "Historia de la familia Buendía a lo largo de varias generaciones en el pueblo ficticio de Macondo.",
            "paginas" => 417,
            "anio_publicacion" => 1967,
            "precio" => 18.50,
            "existencias" => 25,
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);

        Libro::create([
            "titulo" => "La casa de los espíritus",
            "isbn" => "978-8401242281",
            "autor_id" => 2,
            "sinopsis" => "Crónica familiar que abarca cuatro generaciones de la familia Trueba en un país latinoamericano.",
            "paginas" => 448,
            "anio_publicacion" => 1982,
            "precio" => 16.90,
            "existencias" => 18,
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);

        Libro::create([
            "titulo" => "Rayuela",
            "isbn" => "978-8437624747",
            "autor_id" => 3,
            "sinopsis" => "Novela experimental que propone múltiples órdenes de lectura entre París y Buenos Aires.",
            "paginas" => 635,
            "anio_publicacion" => 1963,
            "precio" => 19.75,
            "existencias" => 12,
            "estado" => "activo",
            "slug" => Str::uuid()
        ]);
    }
}
