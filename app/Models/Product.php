<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        "name",
        "category_id",
        "stock",
        "unit_price",
        "state",
        "slug"
    ];
}