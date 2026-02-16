<?php

namespace App\Services;

use App\Models\Berita;

class BeritaService
{
    /**
     * Get published articles with pagination.
     */
    public function getPublished(int $perPage = 6)
    {
        return Berita::published()
            ->orderByDesc('published_at')
            ->paginate($perPage);
    }

    /**
     * Get featured articles for homepage.
     */
    public function getFeatured(int $limit = 3)
    {
        return Berita::published()
            ->featured()
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get a single article by slug.
     */
    public function getBySlug(string $slug)
    {
        return Berita::published()
            ->where('slug', $slug)
            ->firstOrFail();
    }

    /**
     * Get popular articles for sidebar.
     */
    public function getPopular(int $limit = 3)
    {
        return Berita::published()
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get articles by category.
     */
    public function getByCategory(string $category, int $perPage = 6)
    {
        return Berita::published()
            ->byCategory($category)
            ->orderByDesc('published_at')
            ->paginate($perPage);
    }

    /**
     * Store a new article.
     */
    public function store(array $data): Berita
    {
        return Berita::create($data);
    }

    /**
     * Update an article.
     */
    public function update(Berita $berita, array $data): Berita
    {
        $berita->update($data);
        return $berita->fresh();
    }

    /**
     * Delete an article.
     */
    public function delete(Berita $berita): bool
    {
        return $berita->delete();
    }
}
