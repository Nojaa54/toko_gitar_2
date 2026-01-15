<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    // Pastikan tabelnya benar
    protected $table = 'carts';

    // Pastikan kolom ini bisa diisi
    protected $fillable = ['user_id', 'guitar_id', 'qty'];

    public function guitar() {
        return $this->belongsTo(Guitar::class);
    }
}