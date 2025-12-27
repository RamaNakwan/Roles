<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessRule extends Model
{
    use HasFactory;
    protected $fillable = ['entity', 'action', 'conditions'];
    
    protected $casts = [
        'conditions' => 'array',
    ];
}
