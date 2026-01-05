<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'product';
    protected $fillable = [
        'name',
        'description',
        'production_date',
        'type',
        'picture',
        'category_id',
        'price',
    ];

  public function category()
    {
        return $this->hasOne(Category::class,'id','category_id');
    }

}
