<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $fillable=[
               'name',
                'price' ,
                'quantity',
                'description',
                'imagepath',
                'cat_id' 
    ];


    public function cat_id(){
    return $this->belongsTo(Categery::class);
    }


    // if need to know product exist in how many carts
    public function cart(){
        return $this->hasMany(Cart::class);
}
}