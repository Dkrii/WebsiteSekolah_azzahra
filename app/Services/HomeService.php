<?php

namespace App\Services;

use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\Guru;
use App\Models\Pendaftaran;
use App\Models\Prestasi;

class HomeService
{
    /**
     * Get featured news for homepage.
     */
    public function getFeaturedNews(int $limit = 3)
    {
        $featured = Berita::published()
            ->featured()
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();

        if ($featured->isNotEmpty()) {
            return $featured;
        }

        return Berita::published()
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Get upcoming events for homepage.
     */
    public function getUpcomingEvents(int $limit = 3)
    {
        return Kegiatan::upcoming()->limit($limit)->get();
    }

    /**
     * Get achievements for homepage hero.
     */
    public function getAchievements()
    {
        return Prestasi::orderByDesc('year')->get();
    }

    /**
     * Get homepage statistics.
     */
    public function getStats(): array
    {
        return [
            'total_guru' => Guru::active()->count(),
            'total_siswa' => Pendaftaran::byStatus('accepted')->count(),
            'total_berita' => Berita::published()->count(),
        ];
    }
}
