<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'price', 'stock'];

    protected $attributes = ['stock' => 0];

    protected $casts = ['price' => 'float', 'stock' => 'integer'];
}
