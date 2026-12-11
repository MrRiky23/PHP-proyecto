<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = "autores";
    protected $primaryKey = "identificador";

    protected $fillable = [
        "nombre",
        "apellido",
        "nacionalidad",
        "fecha_nacimiento",
        "estado",
        "slug"
    ];
}
