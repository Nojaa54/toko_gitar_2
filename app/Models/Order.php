<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'guitar_id', 'total_price', 'status'];

    // Relasi ke User (Pembeli)
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Gitar
    public function guitar() {
        return $this->belongsTo(Guitar::class);
    }
}