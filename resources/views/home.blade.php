@extends('layouts.app')

@section('title', 'TK Az-zahra - Home Page')

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };

        // DUMMY-CONTENT: Fallback image prestasi masih placeholder publik hingga media CMS terisi.
        $prestasiFallbackImages = [
            'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8423066/pexels-photo-8423066.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8612958/pexels-photo-8612958.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8471973/pexels-photo-8471973.jpeg?auto=compress&cs=tinysrgb&w=1600',
        ];

        $heroPrestasiItems = ($achievements ?? collect())->values()->map(function ($item, $index) use ($resolveImage, $prestasiFallbackImages) {
            $image = $resolveImage($item->photo_url) ?: $prestasiFallbackImages[$index % count($prestasiFallbackImages)];

            return [
                'title' => $item->title,
                'label' => 'PRESTASI',
                'meta' => \Illuminate\Support\Str::limit(strip_tags($item->description ?: 'Prestasi membanggakan TK AZ-ZAHRA.'), 120),
                'year' => $item->year ?: '-',
                'image' => $image,
            ];
        })->all();

        if (count($heroPrestasiItems) === 0) {
            // DUMMY-CONTENT: Fallback item prestasi untuk kondisi database masih kosong.
            $heroPrestasiItems = [
                [
                    'title' => 'Sekolah Ramah Anak Terbaik 2024',
                    'label' => 'PRESTASI',
                    'meta' => 'Apresiasi Dinas Pendidikan untuk lingkungan belajar aman dan menyenangkan.',
                    'year' => '2024',
                    'image' => $prestasiFallbackImages[0],
                ],
                [
                    'title' => 'Juara 1 Lomba Literasi Nasional 2023',
                    'label' => 'PRESTASI',
                    'meta' => 'Siswa TK AZ-ZAHRA meraih juara tingkat nasional kategori literasi awal.',
                    'year' => '2023',
                    'image' => $prestasiFallbackImages[1],
                ],
                [
                    'title' => 'Sekolah Adiwiyata Tingkat Provinsi 2022',
                    'label' => 'PRESTASI',
                    'meta' => 'Program sekolah hijau aktif dengan kebun edukasi dan daur ulang kreatif.',
                    'year' => '2022',
                    'image' => $prestasiFallbackImages[2],
                ],
                [
                    'title' => 'Penghargaan Inovasi Pendidikan Digital 2023',
                    'label' => 'PRESTASI',
                    'meta' => 'Penggunaan media belajar digital interaktif untuk penguatan numerasi anak.',
                    'year' => '2023',
                    'image' => $prestasiFallbackImages[3],
                ],
            ];
        }

        $heroPrestasiSlides = $heroPrestasiItems;
        if (count($heroPrestasiItems) > 1) {
            $firstHeroPrestasi = $heroPrestasiItems[0];
            $lastHeroPrestasi = $heroPrestasiItems[count($heroPrestasiItems) - 1];
            $heroPrestasiSlides = array_merge([$lastHeroPrestasi], $heroPrestasiItems, [$firstHeroPrestasi]);
        }
    @endphp

    <section class="home-hero-zone px-6 py-10 lg:px-16 lg:py-20 flex justify-center">
        <div class="w-full max-w-[1200px] @container">
            <div class="flex flex-col gap-10 lg:flex-row lg:items-center lg:gap-16">
                <div class="flex flex-col gap-6 flex-1">
                    <div class="flex flex-col gap-4 text-left">
                        {{-- <span class="w-fit px-3 py-1 rounded-full bg-primary/20 dark:bg-primary/25 text-primary dark:text-primary-light text-xs font-bold uppercase tracking-wider">
                            Penerimaan Siswa Baru 2024
                        </span> --}}
                        <h1 class="text-white text-4xl lg:text-6xl font-black leading-[1.1] tracking-[-0.033em]">
                            Belajar Seru,<br> <span class="home-hero-accent">Tumbuh Bahagia</span> <br>di TK AZ-ZAHRA
                        </h1>
                        <h2 class="home-hero-subtitle text-lg font-normal leading-relaxed max-w-lg">
                            Membangun karakter dan kecerdasan anak dalam lingkungan yang aman, inklusif, dan penuh kegembiraan.
                        </h2>
                    </div>

                    <div class="flex gap-4 pt-2">
                        <a href="{{ route('pendaftaran') }}"
                            class="flex items-center justify-center rounded-full h-12 px-8 bg-primary hover:bg-primary-dark transition-transform hover:scale-105 text-white text-base font-bold shadow-lg shadow-primary/20">
                            <span>Daftar Sekarang</span>
                        </a>
                        <a href="{{ route('profil') }}"
                            class="flex items-center justify-center rounded-full h-12 px-8 bg-white dark:bg-[#264750] border border-[#dde5f0] dark:border-[#34425f] hover:bg-gray-50 dark:hover:bg-[#34425f] transition-colors text-[#24324a] dark:text-white text-base font-bold">
                            <span>Lihat Profil</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-3 pt-4">
                        {{-- DUMMY-CONTENT: Avatar social proof masih gambar placeholder. --}}
                        <div class="flex -space-x-3">
                            <div class="size-10 rounded-full border-2 border-background-light dark:border-background-dark bg-gray-200"
                                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuChoe1038CJtA9sbRcfI6SYtZGFVzU-lLSuyBKbD90bDiCF_2aBAtb8t_zV2S8g4nLkfONe8uQldMdxzuv05wjahUI05VFJi6ie7XGNPzPAjQH4GvoL5t_UeUdnDaubeTi0q7h9f_OM_RRVenIJC4HylsTDwzoQaA9b4SqR-FK83edptJ40fdAHvlMVVj5jljUTZ_-kpn6fRzQKF7eLnjRLlE4Z_3GBQuI0soFwxvPbl3wow_N0Ipjq6HKX1BfthqwgJR8lbRxhTso'); background-size: cover;"></div>
                            <div class="size-10 rounded-full border-2 border-background-light dark:border-background-dark bg-gray-200"
                                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuBcPc2B6F6mfLyKukjmKN6Xw92ICJ9dAMEY-2BtS4A9orrvBb1FtP5uqIXcrredu0PJDn45fhF1wkHDaCyu7hpcoaNj0h1iIGklPZRjQ4Lci22qIcZWXBwVITKodV5znZP7HxSHyCCxp-WtkltdgOAb9smpk1dsAsUDKqOLM5b0c0KQwNDicVy11zv0gGDRljj-c-7vFIjkSfnjWqjYMabGnFfCKixv1SP-8iJEj9x8hkjRJ7SBVCs1_boHtJN37cwQiJdC4H4KyZM'); background-size: cover;"></div>
                            <div class="size-10 rounded-full border-2 border-background-light dark:border-background-dark bg-gray-200"
                                style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCV3E7yfY9RJu1DGwGexp7GaV1sb_k2numGpH10c0AkzbnqhanKkcyezCXYZknvhm4DfT21tRH5aRu65PPSIiCR-n--GOsME2_-88ivYZ28uexGZ1wBIp0DJJJpvVfxpoyHaazYYsXE91fQzSv1LbmfUZ0cyuiZmI2-9PvtNArTKy3akY3ix6RpSjIThPfO_3WOPEgFTjy_WsFYMe2rOyZ-RcGP2bXYW4ej8nmvmuDsw1dgMwaOqUE17w5lblhvEO5Av4e_h31wJBI'); background-size: cover;"></div>
                        </div>
                        <p class="home-hero-meta text-sm font-medium">Bergabung bersama <span class="home-hero-meta-strong font-bold">500+</span> keluarga bahagia</p>
                    </div>
                </div>

                <div class="flex-1 w-full">
                    @include('partials.prestasi-carousel', [
                        'prestasiItems' => $heroPrestasiItems,
                        'prestasiSlides' => $heroPrestasiSlides,
                        'keyPrefix' => 'home-prestasi',
                        'size' => 'default',
                        'photoOnly' => true,
                        'hideArrows' => true,
                        'clickNavigate' => true,
                    ])
                </div>
            </div>
        </div>
    </section>

    <section class="px-6 py-16 lg:px-16 bg-white dark:bg-[#0f172a]">
        <div class="flex flex-col items-center justify-center max-w-[1200px] mx-auto gap-12">
            <div class="text-center max-w-[720px]">
                <h2 class="text-primary font-bold tracking-wider uppercase text-sm mb-2">Keunggulan Kami</h2>
                <h1 class="text-[#24324a] dark:text-white text-3xl lg:text-4xl font-black leading-tight tracking-[-0.033em]">Kenapa Memilih Kami?</h1>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 w-full">
                <div class="flex flex-col items-start gap-4 rounded-2xl border border-[#dde5f0] dark:border-[#34425f] bg-background-light dark:bg-[#0f172a] p-6 transition-all hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-center size-14 rounded-full bg-primary/20 dark:bg-primary/25 text-primary dark:text-primary-light">
                        <span class="material-symbols-outlined text-[32px]">security</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-[#24324a] dark:text-white text-lg font-bold leading-tight">Keamanan Terjamin</h2>
                        <p class="text-[#6e7891] dark:text-[#aeb8cf] text-sm font-normal leading-normal">Lingkungan sekolah yang aman, pagar tertutup, dan terpantau CCTV 24 jam.</p>
                    </div>
                </div>

                <div class="flex flex-col items-start gap-4 rounded-2xl border border-[#dde5f0] dark:border-[#34425f] bg-background-light dark:bg-[#0f172a] p-6 transition-all hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-center size-14 rounded-full bg-secondary/25 dark:bg-secondary/25 text-secondary dark:text-secondary-light">
                        <span class="material-symbols-outlined text-[32px]">verified</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-[#24324a] dark:text-white text-lg font-bold leading-tight">Guru Bersertifikasi</h2>
                        <p class="text-[#6e7891] dark:text-[#aeb8cf] text-sm font-normal leading-normal">Tenaga pengajar profesional dan berpengalaman di pendidikan anak usia dini.</p>
                    </div>
                </div>

                <div class="flex flex-col items-start gap-4 rounded-2xl border border-[#dde5f0] dark:border-[#34425f] bg-background-light dark:bg-[#0f172a] p-6 transition-all hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-center size-14 rounded-full bg-primary/20 dark:bg-primary/25 text-primary dark:text-primary-light">
                        <span class="material-symbols-outlined text-[32px]">toys</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-[#24324a] dark:text-white text-lg font-bold leading-tight">Area Bermain Luas</h2>
                        <p class="text-[#6e7891] dark:text-[#aeb8cf] text-sm font-normal leading-normal">Fasilitas bermain outdoor dan indoor yang luas untuk eksplorasi anak.</p>
                    </div>
                </div>

                <div class="flex flex-col items-start gap-4 rounded-2xl border border-[#dde5f0] dark:border-[#34425f] bg-background-light dark:bg-[#0f172a] p-6 transition-all hover:-translate-y-1 hover:shadow-lg">
                    <div class="flex items-center justify-center size-14 rounded-full bg-secondary/25 dark:bg-secondary/25 text-secondary dark:text-secondary-light">
                        <span class="material-symbols-outlined text-[32px]">menu_book</span>
                    </div>
                    <div class="flex flex-col gap-2">
                        <h2 class="text-[#24324a] dark:text-white text-lg font-bold leading-tight">Kurikulum Terbaik</h2>
                        <p class="text-[#6e7891] dark:text-[#aeb8cf] text-sm font-normal leading-normal">Metode pembelajaran modern yang menyenangkan dan berfokus pada anak.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-6 py-16 lg:px-16 bg-background-light dark:bg-background-dark">
        <div class="max-w-[1200px] mx-auto flex flex-col gap-8">
            <div class="flex flex-col md:flex-row items-start md:items-end justify-between gap-4">
                <div>
                    <h2 class="text-[#24324a] dark:text-white text-3xl font-black leading-tight tracking-[-0.015em]">Kegiatan Terbaru</h2>
                    <p class="text-[#6e7891] dark:text-[#aeb8cf] mt-2">Momen seru dan pembelajaran anak-anak minggu ini.</p>
                </div>
                <a class="text-primary font-bold hover:underline flex items-center gap-1" href="{{ route('berita.index') }}">
                    Lihat Semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse ($featuredNews->take(3) as $news)
                    @php
                        $newsImage = $resolveImage($news->thumbnail_url);
                    @endphp
                    <a href="{{ route('berita.show', $news->slug) }}"
                        class="flex flex-col gap-0 rounded-2xl overflow-hidden bg-white dark:bg-[#0f172a] shadow-sm hover:shadow-md transition-shadow group">
                        <div class="w-full aspect-video bg-gray-200 bg-center bg-cover transition-transform duration-500 group-hover:scale-105"
                            @if ($newsImage) style="background-image: url('{{ $newsImage }}');" @endif>
                        </div>
                        <div class="p-6 flex flex-col gap-3 relative bg-white dark:bg-[#0f172a]">
                            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary dark:text-primary-light">
                                <span class="material-symbols-outlined text-sm">calendar_today</span>
                                {{ optional($news->published_at)->format('d M Y') ?: '-' }}
                            </div>
                            <h3 class="text-[#24324a] dark:text-white text-xl font-bold leading-tight group-hover:text-primary transition-colors line-clamp-2">{{ $news->title }}</h3>
                            <p class="text-[#6e7891] dark:text-[#aeb8cf] text-sm line-clamp-2">
                                {{ \Illuminate\Support\Str::limit(strip_tags($news->content), 120) }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center rounded-2xl border border-[#dde5f0] dark:border-[#34425f] p-8">
                        <p class="text-[#6e7891] dark:text-[#aeb8cf]">Belum ada kegiatan terbaru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="home-testimonial-zone px-6 py-20 lg:px-16 dark:from-[#0f172a] dark:to-[#213d45]">
        <div class="max-w-[800px] mx-auto text-center flex flex-col items-center gap-8">
            <div class="size-16 bg-primary rounded-full flex items-center justify-center text-white shadow-lg shadow-secondary-light dark:shadow-none">
                <span class="material-symbols-outlined text-[32px]">format_quote</span>
            </div>
            {{-- DUMMY-CONTENT: Blok testimoni homepage masih statis dan belum terhubung ke data testimoni CMS. --}}
            <blockquote class="home-testimonial-quote text-2xl lg:text-3xl font-medium leading-relaxed italic">
                "Anak saya sangat senang bersekolah di sini. Perubahan karakternya sangat positif, jadi lebih mandiri dan percaya diri. Gurunya sabar dan fasilitasnya lengkap!"
            </blockquote>
            <div class="flex flex-col items-center gap-2">
                <div class="size-16 rounded-full bg-gray-300 border-2 border-primary"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuD_cXdr9K6IBHrtLXX4r7zxGaVGj4wjTLu89AClenBrLzGt0eGgWOxJOdZjOWIHnUFXCiMQt2oRAIIHVH3X1oPuO_vCK-1_USYvE6UUfZvgag_P5Sizu7tbFs6nuqm2Fkc72VRmRtKpXXc-S4mqifrJTb5ZR3EG3xb2VZsxvaenN-qwInfSl0AQ_OmU6QbbkSKzEOR_UFzxbXVQeeSeVrsG7lNu28oEhuUnla-RmFHXvABdZ6IRhPBGr7oPDIgiQ4GrnHv1zTgxdW8"); background-size: cover;'></div>
                <div>
                    <h4 class="text-white font-bold text-lg">Ibu Siti Nurhaliza</h4>
                    <p class="text-white/80 text-sm">Orang Tua Murid - Kelas Bintang</p>
                </div>
            </div>
        </div>
    </section>
@endsection
