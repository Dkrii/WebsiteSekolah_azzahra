<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'photo_url',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function scopeUpcoming($query)
    {
        return $query->whereDate('event_date', '>=', today())->orderBy('event_date');
    }
}
