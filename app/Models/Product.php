<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
 

class Product extends Model
{
    //
    protected $fillable = ['name', 'slug', 'category_id', 'price', 'image', 'description', 'status'];

}
