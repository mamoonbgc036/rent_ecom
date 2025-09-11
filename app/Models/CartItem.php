<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $guarded = ['id'];

    public function food(){
        return $this->belongsTo(Food::class, 'food_id');
    }
}
