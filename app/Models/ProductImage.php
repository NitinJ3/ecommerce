<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{   
    protected $table = 'productimages';
    protected $fillable = ['product_id', 'paths']; // paths will store array as JSON
    public $timestamps = false; 

    protected $casts = [
        'paths' => 'array', // automatically cast JSON <-> array
    ];
}
