<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            "title" => "Cien años de soledad",
            "isbn" => "978-0307474728",
            "author_id" => 1,
            "synopsis" => "Historia de la familia Buendía a lo largo de varias generaciones en el pueblo ficticio de Macondo.",
            "pages" => 417,
            "publication_year" => 1967,
            "price" => 18.50,
            "stock" => 25,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Book::create([
            "title" => "La casa de los espíritus",
            "isbn" => "978-8401242281",
            "author_id" => 2,
            "synopsis" => "Crónica familiar que abarca cuatro generaciones de la familia Trueba en un país latinoamericano.",
            "pages" => 448,
            "publication_year" => 1982,
            "price" => 16.90,
            "stock" => 18,
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Book::create([
            "title" => "Rayuela",
            "isbn" => "978-8437624747",
            "author_id" => 3,
            "synopsis" => "Novela experimental que propone múltiples órdenes de lectura entre París y Buenos Aires.",
            "pages" => 635,
            "publication_year" => 1963,
            "price" => 19.75,
            "stock" => 12,
            "state" => "active",
            "slug" => Str::uuid()
        ]);
    }
}
