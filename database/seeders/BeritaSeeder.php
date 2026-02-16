<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    public function run()
    {
        $articles = [
            [
                'title' => 'Keseruan Outing Class ke Taman Safari Indonesia',
                'slug' => 'keseruan-outing-class-ke-taman-safari',
                'content' => '<p>Siswa-siswi TK Az-Zahra belajar mengenal hewan secara langsung dengan penuh keceriaan dan antusiasme tinggi.</p><p>Kegiatan outing class ini bertujuan untuk memberikan pengalaman belajar langsung kepada anak-anak tentang berbagai jenis hewan dan habitatnya. Anak-anak sangat antusias melihat berbagai satwa dari dekat.</p>',
                'thumbnail_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDMR3JF61J9AN-Hs5XdQFzksu9DR1GgJ9Cr32pR6CL-ZoQjpl1yYz4lobwSYriegroTcv_4jtgetmwQIvRLyJlJSQ0AK5_qXFekTvkgGmw_0mgg0sE7Rfx5EOoyOpHAox6LiqWILL24nkg0WXXHCamxPY9g3ZpdkbmpQbTk1cpvC65adNx72unckq2Aan90w-bqwR5CupYr49KiXGwXAP2cuQlQuYvko3PpJS5178uZ3c3l1TNsZlqknJkxQ9av5VjY0ruQYocmf84',
                'category' => 'kegiatan',
                'published_at' => '2023-10-12',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Juara 1 Lomba Mewarnai Tingkat Kota',
                'slug' => 'juara-1-lomba-mewarnai-tingkat-kota',
                'content' => '<p>Ananda Rizky berhasil membawa pulang piala kemenangan dalam lomba mewarnai yang diadakan oleh Dinas Pendidikan.</p><p>Prestasi ini membuktikan bahwa program seni di TK Az-Zahra mampu mengembangkan bakat dan kreativitas anak-anak sejak dini.</p>',
                'thumbnail_url' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCiz2TWklqUiQ-i9AALYWcCRc_3Q_MD_Ua8_zT2yJRDR7uQHk4uwKuvwQbTiK8vmvjfn-XTRGFHH0q19LWPR_mqIpTRri_qftqKwgG_mRcMHNF-lowqkNi9Rz8ikux-UAE53KtN-jPOw1uQW6GDdhcnXRK3AlD_OickNOco1aR70niuXn7Ah-5tuPpASkNq3765LesQJBfs02gMHv4hdXBY_6PSnzGBTWSXe1Z5wSkQR8XZgb-84dT5ow0qsx4cAC4jJjUt5b-Uk7c',
                'category' => 'prestasi',
                'published_at' => '2023-10-05',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'title' => 'Perayaan Hari Kemerdekaan yang Meriah',
                'slug' => 'perayaan-hari-kemerdekaan-meriah',
                'content' => '<p>TK Az-Zahra merayakan HUT RI ke-78 dengan berbagai lomba seru dan penampilan spesial dari murid-murid yang penuh semangat.</p><p>Berbagai lomba tradisional seperti balap karung, makan kerupuk, dan lomba mewarnai digelar dalam suasana yang sangat meriah.</p>',
                'thumbnail_url' => null,
                'category' => 'kegiatan',
                'published_at' => '2023-08-17',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Workshop Parenting: Mendidik Anak di Era Digital',
                'slug' => 'workshop-parenting-mendidik-anak-era-digital',
                'content' => '<p>Sekolah mengadakan workshop parenting untuk membantu orang tua memahami tantangan mendidik anak di era digital.</p><p>Kegiatan ini menghadirkan narasumber dari pakar psikologi anak yang memberikan tips-tips praktis bagi orang tua.</p>',
                'thumbnail_url' => null,
                'category' => 'edukasi',
                'published_at' => '2023-09-20',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Wisuda Angkatan ke-15 TK Az-Zahra',
                'slug' => 'wisuda-angkatan-ke-15',
                'content' => '<p>Acara wisuda yang penuh haru dan kebahagiaan melepas 45 siswa-siswi yang siap melanjutkan ke jenjang Sekolah Dasar.</p>',
                'thumbnail_url' => null,
                'category' => 'event',
                'published_at' => '2023-06-15',
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'title' => 'Pentas Seni Akhir Tahun 2023',
                'slug' => 'pentas-seni-akhir-tahun-2023',
                'content' => '<p>Pentas seni tahunan yang menampilkan bakat luar biasa anak-anak dalam menari, bernyanyi, dan bermain drama.</p><p>Acara ini dihadiri oleh seluruh orang tua dan wali murid serta tamu undangan dari Dinas Pendidikan setempat.</p>',
                'thumbnail_url' => null,
                'category' => 'event',
                'published_at' => '2023-12-20',
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        foreach ($articles as $article) {
            Berita::create($article);
        }
    }
}
