<?php

namespace App\Models;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{    
     protected $fillable = ['user_id','product_ids','total_price',];
      protected $casts = [
        'product_ids' => 'array',
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

}
