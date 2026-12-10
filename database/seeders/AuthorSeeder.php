<?php

namespace Database\Seeders;

use App\Models\Author;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            "name" => "Gabriel",
            "last_name" => "García Márquez",
            "nationality" => "Colombiana",
            "birth_date" => "1927-03-06",
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Author::create([
            "name" => "Isabel",
            "last_name" => "Allende",
            "nationality" => "Chilena",
            "birth_date" => "1942-08-02",
            "state" => "active",
            "slug" => Str::uuid()
        ]);

        Author::create([
            "name" => "Julio",
            "last_name" => "Cortázar",
            "nationality" => "Argentina",
            "birth_date" => "1914-08-26",
            "state" => "active",
            "slug" => Str::uuid()
        ]);
    }
}
