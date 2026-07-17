<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venture extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'industry', 'target_date', 'description', 'status'
    ];

    // Relasi: Satu startup dimiliki oleh satu user
    public function user() {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu startup memiliki banyak modul
    public function modules() {
        return $this->hasMany(VentureModule::class);
    }
}