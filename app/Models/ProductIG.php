<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductIG extends Model
{
    protected $table = 'products_ig';

    protected $fillable = [
        'name',
        'price',
        'stock',
    ];
}
