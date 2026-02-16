<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GaleriAlbum;
use App\Models\GaleriPhoto;

class GaleriSeeder extends Seeder
{
    public function run()
    {
        $albums = [
            [
                'title' => 'Wisuda Angkatan 2023',
                'slug' => 'wisuda-angkatan-2023',
                'description' => 'Momen bahagia pelepasan siswa-siswi angkatan 2023.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBQRTGT3WAPw8SKmWRmYZrTBLxLFHbsjPRRl_iXEaHXR2KJzHPuL3hCaT8ygPHF3wEMr4UrmVLuqNw5U-TyyFCOqtj-W3QqeW8-UORQp-fwtFJATjCqE2UQ17WaIcW4XY3BuMR3',
                'category' => 'Wisuda',
                'event_date' => '2023-06-15',
            ],
            [
                'title' => 'Pentas Seni Budaya',
                'slug' => 'pentas-seni-budaya',
                'description' => 'Kreativitas anak-anak dalam pertunjukan seni dan budaya nusantara.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAA3DGKxDg-qMRMp92b5GNoxv1pqQZfN_PQJ5YifH0z7-MNJaWLHiK9d1-K2P4r3bDqvHhVlQ',
                'category' => 'Pentas Seni',
                'event_date' => '2023-12-20',
            ],
            [
                'title' => 'Outing Taman Safari',
                'slug' => 'outing-taman-safari',
                'description' => 'Petualangan seru anak-anak belajar mengenal hewan dari dekat.',
                'cover_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCM6YmfuJtQHZj88NtYuVTh0gJnMEQk7mhFAu7GCbCPmxVjZ9baqI5w8hpB2',
                'category' => 'Outing',
                'event_date' => '2023-10-12',
            ],
            [
                'title' => 'Hari Kartini',
                'slug' => 'hari-kartini',
                'description' => 'Peringatan hari Kartini dengan parade baju adat dari seluruh nusantara.',
                'cover_url' => null,
                'category' => 'Kegiatan Kelas',
                'event_date' => '2023-04-21',
            ],
            [
                'title' => 'Lomba 17 Agustus',
                'slug' => 'lomba-17-agustus',
                'description' => 'Keseruan lomba-lomba tradisional dalam rangka perayaan kemerdekaan.',
                'cover_url' => null,
                'category' => 'Lomba',
                'event_date' => '2023-08-17',
            ],
            [
                'title' => 'Market Day',
                'slug' => 'market-day',
                'description' => 'Anak-anak belajar berjualan dan mengenal konsep ekonomi sederhana.',
                'cover_url' => null,
                'category' => 'Kegiatan Kelas',
                'event_date' => '2023-09-10',
            ],
        ];

        foreach ($albums as $albumData) {
            $album = GaleriAlbum::create(array_merge($albumData, ['is_active' => true]));

            // Create sample photos for each album
            for ($i = 1; $i <= 3; $i++) {
                GaleriPhoto::create([
                    'album_id' => $album->id,
                    'photo_url' => $albumData['cover_url'] ?? 'https://via.placeholder.com/800x600',
                    'caption' => $albumData['title'] . ' - Foto ' . $i,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
