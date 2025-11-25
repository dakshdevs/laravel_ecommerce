<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chekout extends Model
{
            protected $table = 'checkout';
            protected $primaryKey = 'checkout_id';
            protected $fillables = ['user_id', 'first_name', 'last_name', 'email', 'address'
                    ,'country', 'state', 'zip', 'product_name', 'product_price', 'product_quantity'];
}
