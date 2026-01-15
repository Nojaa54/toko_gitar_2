<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guitar extends Model
{
    protected $fillable = ['brand', 'model', 'type', 'price', 'stock', 'description', 'image'];
}
