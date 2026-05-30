<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[\Illuminate\Database\Eloquent\Attributes\Fillable(['name', 'email', 'phone', 'subject', 'message', 'read_at', 'status'])]
class Pesan extends Model
{
    use HasFactory;

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
