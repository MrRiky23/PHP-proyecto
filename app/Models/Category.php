<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

//#[Fillable(['name', 'email','password'])]
class Category extends Model
{
    use HasFactory;
    
    protected $fillable = [
        "code",
        "name",
        "description",
        "status",
        "slug"
    ];
}
