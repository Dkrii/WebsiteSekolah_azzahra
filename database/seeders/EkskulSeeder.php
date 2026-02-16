<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ekskul;
use App\Models\Kegiatan;

class EkskulSeeder extends Seeder
{
    public function run()
    {
        // ─── Extracurricular Activities ─────────────────────────
        $ekskuls = [
            [
                'name' => 'Menari Tradisional',
                'description' => 'Mengenal dan melestarikan tarian tradisional nusantara sejak dini.',
                'schedule' => 'Senin, 10:00 - 11:00',
            ],
            [
                'name' => 'Melukis & Mewarnai',
                'description' => 'Mengembangkan kreativitas dan imajinasi melalui seni rupa.',
                'schedule' => 'Selasa, 10:00 - 11:00',
            ],
            [
                'name' => 'Drum Band Mini',
                'description' => 'Melatih koordinasi dan kekompakan melalui musik marching band.',
                'schedule' => 'Rabu, 10:00 - 11:00',
            ],
            [
                'name' => 'Bahasa Inggris Fun',
                'description' => 'Belajar bahasa Inggris dasar melalui lagu, cerita, dan permainan.',
                'schedule' => 'Kamis, 10:00 - 11:00',
            ],
            [
                'name' => 'Robotik Dasar',
                'description' => 'Pengenalan robotik sederhana untuk merangsang logika dan problem solving.',
                'schedule' => 'Jumat, 10:00 - 11:00',
            ],
        ];

        foreach ($ekskuls as $ekskul) {
            Ekskul::create(array_merge($ekskul, ['is_active' => true]));
        }

        // ─── Upcoming Events / Kegiatan ─────────────────────────
        $events = [
            [
                'title' => 'Open House TK Az-Zahra',
                'description' => 'Kunjungan terbuka untuk calon orang tua murid.',
                'event_date' => '2026-03-15',
                'location' => 'TK Az-Zahra',
            ],
            [
                'title' => 'Peringatan Isra Miraj',
                'description' => 'Kegiatan keagamaan dan pentas seni Islami.',
                'event_date' => '2026-02-27',
                'location' => 'Aula TK Az-Zahra',
            ],
            [
                'title' => 'Field Trip ke Kebun Raya Bogor',
                'description' => 'Outing class untuk belajar mengenal berbagai tumbuhan.',
                'event_date' => '2026-04-10',
                'location' => 'Kebun Raya Bogor',
            ],
        ];

        foreach ($events as $event) {
            Kegiatan::create($event);
        }
    }
}
