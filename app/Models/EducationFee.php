<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'registration_fee',
        'entrance_fee',
        'monthly_fee',
        'start_month',
        'start_year',
        'end_month',
        'end_year',
        'waves',
        'discount_note',
        'installment_note',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'registration_fee' => 'integer',
        'entrance_fee' => 'integer',
        'monthly_fee' => 'integer',
        'start_month' => 'integer',
        'start_year' => 'integer',
        'end_month' => 'integer',
        'end_year' => 'integer',
        'waves' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('updated_at');
    }

    public static function activeOrLatest(): ?self
    {
        return static::query()->active()->ordered()->first()
            ?? static::query()->ordered()->first();
    }

    public static function resolveAcademicYear(?string $fallback = null): string
    {
        $academicYear = static::activeOrLatest()?->academic_year;

        if (filled($academicYear)) {
            return (string) $academicYear;
        }

        return $fallback ?: date('Y') . '/' . (date('Y') + 1);
    }

    public static function activeOrLatestSet()
    {
        $active = static::query()->active()->ordered()->get();

        if ($active->isNotEmpty()) {
            return $active;
        }

        return static::query()->ordered()->get();
    }

    public function resolvedWaves(): array
    {
        $waves = collect($this->waves ?? [])
            ->filter(fn ($wave) => is_array($wave))
            ->map(function (array $wave, int $index): array {
                return [
                    'label' => filled($wave['label'] ?? null) ? (string) $wave['label'] : 'Gelombang ' . ($index + 1),
                    'start_date' => $wave['start_date'] ?? null,
                    'end_date' => $wave['end_date'] ?? null,
                    'registration_fee' => isset($wave['registration_fee']) ? (int) $wave['registration_fee'] : (int) $this->registration_fee,
                    'entrance_fee' => isset($wave['entrance_fee']) ? (int) $wave['entrance_fee'] : (int) $this->entrance_fee,
                    'monthly_fee' => isset($wave['monthly_fee']) ? (int) $wave['monthly_fee'] : (int) $this->monthly_fee,
                    'note' => filled($wave['note'] ?? null) ? (string) $wave['note'] : null,
                    'sort_order' => isset($wave['sort_order']) ? (int) $wave['sort_order'] : $index,
                    'is_active' => (bool) ($wave['is_active'] ?? true),
                ];
            })
            ->filter(fn (array $wave) => $wave['is_active'])
            ->sortBy('sort_order')
            ->values()
            ->all();

        if (count($waves) > 0) {
            return $waves;
        }

        return [[
            'label' => 'Gelombang 1',
            'start_date' => null,
            'end_date' => null,
            'registration_fee' => (int) $this->registration_fee,
            'entrance_fee' => (int) $this->entrance_fee,
            'monthly_fee' => (int) $this->monthly_fee,
            'note' => filled($this->discount_note) ? (string) $this->discount_note : null,
            'sort_order' => 0,
            'is_active' => true,
        ]];
    }
}
