<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';
    protected $primaryKey = 'cart_id';
    protected $fillable = ['user_id','product_id', 'name', 'price', 'quantity','image', 'total'];
}
