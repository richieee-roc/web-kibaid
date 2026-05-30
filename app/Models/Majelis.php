<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[\Illuminate\Database\Eloquent\Attributes\Fillable(['name', 'role', 'photo', 'bio', 'contact', 'order', 'active'])]
class Majelis extends Model
{
    use HasFactory;

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
    ];
}
