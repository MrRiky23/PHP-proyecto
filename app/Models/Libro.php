<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = "libros";
    protected $primaryKey = "identificador";

    protected $fillable = [
        "titulo",
        "isbn",
        "autor_id",
        "sinopsis",
        "paginas",
        "anio_publicacion",
        "precio",
        "existencias",
        "estado",
        "slug"
    ];
}
