<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $primaryKey = "identificador";

    protected $fillable = [
        "name",
        "last_name",
        "nationality",
        "birth_date",
        "state",
        "slug"
    ];
}
