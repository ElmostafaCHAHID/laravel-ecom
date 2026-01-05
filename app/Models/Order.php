<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // public $timestamps = false;

    // protected $fillable = ['user_id', 'quantity', 'total_price'];
      protected $table = 'orders';
      protected $fillable = ['order_date', 'user_id'];

    // public function items()
    // {
    //     return $this->hasMany(OrderItem::class);
    // }
}




