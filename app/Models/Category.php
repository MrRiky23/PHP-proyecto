<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

//#[Fillable(['name', 'email','password'])]
class Category extends Model
{
    protected $fillable = [
        "code",
        "name",
        "description",
        "status",
        "slug"
    ];
}
