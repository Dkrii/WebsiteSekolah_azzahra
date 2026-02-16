<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GaleriAlbum extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_url',
        'category',
        'event_date',
        'is_active',
    ];

    protected $casts = [
        'event_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $album): void {
            $seed = filled($album->slug) ? $album->slug : $album->title;
            $album->slug = static::generateUniqueSlug($seed);
        });

        static::updated(function (self $album): void {
            if (! $album->wasChanged('cover_url')) {
                return;
            }

            $originalCover = (string) $album->getOriginal('cover_url');

            if (blank($originalCover) || Str::startsWith($originalCover, ['http://', 'https://'])) {
                return;
            }

            $stillUsedByPhoto = $album->photos()
                ->where('photo_url', $originalCover)
                ->exists();

            if (! $stillUsedByPhoto) {
                Storage::disk('public')->delete($originalCover);
            }
        });

        static::deleting(function (self $album): void {
            $paths = collect([$album->cover_url])
                ->merge($album->photos()->pluck('photo_url'))
                ->filter()
                ->unique();

            foreach ($paths as $path) {
                if (Str::startsWith((string) $path, ['http://', 'https://'])) {
                    continue;
                }

                Storage::disk('public')->delete((string) $path);
            }
        });
    }

    protected static function generateUniqueSlug(string $seed, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($seed);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'galeri-album';

        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId, fn($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function photos(): HasMany
    {
        return $this->hasMany(GaleriPhoto::class, 'album_id')->orderBy('sort_order');
    }

    public function firstPhoto(): HasOne
    {
        return $this->hasOne(GaleriPhoto::class, 'album_id')
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(GaleriVideo::class, 'album_id')->orderBy('sort_order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getPhotoCountAttribute()
    {
        return $this->photos()->count();
    }

    public function getVideoCountAttribute()
    {
        return $this->videos()->count();
    }

    public function getEffectiveCoverUrlAttribute(): ?string
    {
        if (filled($this->cover_url)) {
            return $this->cover_url;
        }

        if ($this->relationLoaded('firstPhoto')) {
            return $this->firstPhoto?->photo_url;
        }

        return $this->firstPhoto()->value('photo_url');
    }
}
