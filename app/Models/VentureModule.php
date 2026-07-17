<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentureModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'venture_id', 'module_type', 'content', 'scratchpad', 'version', 'is_latest'
    ];

    protected $casts = [
        'content' => 'array',
        'is_latest' => 'boolean',
    ];

    public function venture() {
        return $this->belongsTo(Venture::class);
    }
}