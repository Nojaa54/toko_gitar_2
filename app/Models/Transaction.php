<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'guitar_id', 
        'address', 
        'proof_of_payment', 
        'status', 
        'total_price'
    ];

    // Relasi ke User
    public function user() {
        return $this->belongsTo(User::class);
    }

    // RELASI KE GITAR (WAJIB ADA AGAR BISA BACA BRAND)
    public function guitar() {
        return $this->belongsTo(Guitar::class);
    }
}