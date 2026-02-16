<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    public const CATEGORY_LABELS = [
        'pengumuman' => 'Pengumuman',
        'kegiatan' => 'Kegiatan',
        'prestasi' => 'Prestasi',
        'edukasi' => 'Edukasi',
        'event' => 'Event',
    ];

    protected $fillable = [
        'title',
        'slug',
        'content',
        'thumbnail_url',
        'category',
        'published_at',
        'is_featured',
        'is_active',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $berita): void {
            $seed = filled($berita->slug) ? $berita->slug : $berita->title;
            $berita->slug = static::generateUniqueSlug($seed);
        });
    }

    public static function categoryLabels(): array
    {
        return self::CATEGORY_LABELS;
    }

    public static function allowedCategories(): array
    {
        return array_keys(self::CATEGORY_LABELS);
    }

    protected static function generateUniqueSlug(string $seed, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($seed);
        $baseSlug = $baseSlug !== '' ? $baseSlug : 'berita';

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

    public function scopePublished($query)
    {
        return $query->where('is_active', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
