<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $primaryKey = "identificador";

    protected $fillable = [
        "title",
        "isbn",
        "author_id",
        "synopsis",
        "pages",
        "publication_year",
        "price",
        "stock",
        "state",
        "slug"
    ];
}
