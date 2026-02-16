<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'vision',
        'mission',
        'address',
        'phone',
        'whatsapp',
        'email',
        'operating_hours',
        'logo_url',
    ];

    protected $casts = [
        'operating_hours' => 'array',
    ];
}
