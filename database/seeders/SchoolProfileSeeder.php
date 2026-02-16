<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SchoolProfile;
use App\Models\Guru;
use App\Models\Prestasi;
use App\Models\Faq;

class SchoolProfileSeeder extends Seeder
{
    public function run()
    {
        // ─── School Profile ─────────────────────────────────────
        SchoolProfile::create([
            'name' => 'TK Az-Zahra',
            'description' => 'Membangun karakter dan kecerdasan anak dalam lingkungan yang aman, inklusif, dan penuh kegembiraan.',
            'vision' => 'Menjadi lembaga pendidikan anak usia dini yang unggul dalam membentuk generasi yang berakhlak mulia, cerdas, kreatif, dan mandiri.',
            'mission' => "1. Menyelenggarakan pendidikan yang mengintegrasikan nilai-nilai Islam dalam setiap kegiatan pembelajaran.\n2. Mengembangkan potensi anak secara optimal melalui metode pembelajaran yang menyenangkan.\n3. Membangun karakter anak yang mandiri, disiplin, dan bertanggung jawab.\n4. Menciptakan lingkungan belajar yang aman, nyaman, dan kondusif.\n5. Menjalin kerjasama yang baik antara sekolah, orang tua, dan masyarakat.",
            'address' => 'Jl. Melati Indah No. 123, Kebayoran Baru, Jakarta Selatan, 12160',
            'phone' => '(021) 789-1234',
            'whatsapp' => '0812-3456-7890',
            'email' => 'info@tkazzahra.sch.id',
            'operating_hours' => [
                'weekday' => 'Senin - Jumat: 07:00 - 14:00',
                'saturday' => 'Sabtu: 08:00 - 12:00 (Janji Temu)',
            ],
        ]);

        // ─── Teachers / Guru ────────────────────────────────────
        $teachers = [
            ['name' => 'Ibu Siti Nurhaliza, S.Pd', 'position' => 'Kepala Sekolah', 'sort_order' => 1],
            ['name' => 'Ibu Dewi Kartini, S.Pd', 'position' => 'Guru Kelas A', 'sort_order' => 2],
            ['name' => 'Ibu Ratna Sari, S.Pd', 'position' => 'Guru Kelas B', 'sort_order' => 3],
            ['name' => 'Bapak Ahmad Fauzi', 'position' => 'Guru Agama', 'sort_order' => 4],
            ['name' => 'Ibu Maya Putri', 'position' => 'Guru Seni & Kreativitas', 'sort_order' => 5],
            ['name' => 'Bapak Rudi Hartono', 'position' => 'Guru Olahraga', 'sort_order' => 6],
        ];

        foreach ($teachers as $teacher) {
            Guru::create(array_merge($teacher, ['is_active' => true]));
        }

        // ─── Achievements / Prestasi ────────────────────────────
        $achievements = [
            ['title' => 'Sekolah Ramah Anak Terbaik 2023', 'description' => 'Penghargaan dari Dinas Pendidikan untuk kategori sekolah ramah anak terbaik.', 'year' => '2023'],
            ['title' => 'Juara 1 Lomba Mewarnai Tingkat Kota', 'description' => 'Ananda Rizky berhasil meraih juara 1 lomba mewarnai tingkat kota.', 'year' => '2023'],
            ['title' => 'Akreditasi A', 'description' => 'Mendapatkan akreditasi A dari BAN PAUD PNF.', 'year' => '2022'],
        ];

        foreach ($achievements as $achievement) {
            Prestasi::create($achievement);
        }

        // ─── FAQs ──────────────────────────────────────────────
        $faqs = [
            [
                'question' => 'Berapa biaya pendaftaran di TK Az-Zahra?',
                'answer' => 'Biaya pendaftaran untuk tahun ajaran baru adalah Rp 250.000 (sudah termasuk formulir). Untuk rincian biaya SPP dan uang gedung, silakan hubungi admin kami melalui WhatsApp atau download brosur di menu Program.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah tersedia fasilitas antar-jemput?',
                'answer' => 'Ya, kami menyediakan layanan antar-jemput untuk area sekitar Kebayoran Baru dengan biaya tambahan bulanan. Armada kami dilengkapi dengan pendamping untuk memastikan keamanan anak.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Apa saja dokumen yang perlu disiapkan?',
                'answer' => 'Dokumen yang perlu disiapkan antara lain: Fotokopi Akta Kelahiran, Kartu Keluarga (KK), KTP Orang Tua, dan Pas Foto anak ukuran 3x4 (2 lembar).',
                'sort_order' => 3,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create(array_merge($faq, ['is_active' => true]));
        }
    }
}
