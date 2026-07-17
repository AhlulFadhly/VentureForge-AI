<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'venture_id', 'action_type', 'description'
    ];

    public function venture() {
        return $this->belongsTo(Venture::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}