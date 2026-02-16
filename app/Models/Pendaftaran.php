<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_name',
        'birth_place',
        'birth_date',
        'gender',
        'address',
        'photo_url',
        'academic_year',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function orangTua()
    {
        return $this->hasOne(OrangTua::class);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
