<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[\Illuminate\Database\Eloquent\Attributes\Fillable(['title', 'description', 'location', 'date', 'start_time', 'end_time', 'status'])]
class Jadwal extends Model
{
    use HasFactory;

    protected $casts = [
        'date' => 'date',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'confirmed')
            ->where('date', '>=', today())
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc');
    }

    public function scopeByDay($query, $day)
    {
        return $query->where('date', $day)
            ->where('status', 'confirmed')
            ->orderBy('start_time', 'asc');
    }
}
