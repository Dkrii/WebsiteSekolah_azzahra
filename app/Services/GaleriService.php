<?php

namespace App\Services;

use App\Models\GaleriAlbum;
use Illuminate\Support\Collection;

class GaleriService
{
    /**
     * Get all active albums, optionally filtered by category.
     */
    public function getActiveAlbums(string $category = null, int $perPage = 9)
    {
        $query = GaleriAlbum::active()
            ->with('firstPhoto')
            ->withCount(['photos', 'videos'])
            ->orderByDesc('event_date');

        if ($category) {
            $query->where('category', $category);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get all active gallery categories.
     */
    public function getActiveCategories(): Collection
    {
        return GaleriAlbum::active()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category')
            ->distinct()
            ->pluck('category');
    }

    /**
     * Get highlight albums for hero/video strip.
     */
    public function getHighlightAlbums(int $limit = 2): Collection
    {
        return GaleriAlbum::active()
            ->with('firstPhoto')
            ->withCount(['photos', 'videos'])
            ->orderByDesc('event_date')
            ->limit($limit)
            ->get();
    }

    /**
     * Get a single active album.
     */
    public function getActiveAlbum(string $slug): GaleriAlbum
    {
        return GaleriAlbum::active()
            ->where('slug', $slug)
            ->with('firstPhoto')
            ->withCount(['photos', 'videos'])
            ->firstOrFail();
    }

    /**
     * Store a new album.
     */
    public function storeAlbum(array $data): GaleriAlbum
    {
        return GaleriAlbum::create($data);
    }

    /**
     * Update an album.
     */
    public function updateAlbum(GaleriAlbum $album, array $data): GaleriAlbum
    {
        $album->update($data);
        return $album->fresh();
    }

    /**
     * Delete an album and its media.
     */
    public function deleteAlbum(GaleriAlbum $album): bool
    {
        return $album->delete(); // cascade deletes photos and videos
    }
}
