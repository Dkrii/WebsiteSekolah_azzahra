@extends('layouts.app')

@section('title', 'TK Ceria Mandiri - Profil Page')

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };

        $schoolName = $profile?->name ?? 'TK Ceria Mandiri';
        $schoolDescription = \Illuminate\Support\Str::limit(strip_tags($profile?->description ?? ''), 180);
        $teachersList = $teachers->take(4);
        $hasMoreTeachers = $teachers->count() > $teachersList->count();

        // DUMMY-CONTENT: Fallback image prestasi masih placeholder publik hingga data media prestasi terisi.
        $prestasiFallbackImages = [
            'https://images.pexels.com/photos/8613089/pexels-photo-8613089.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8423066/pexels-photo-8423066.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8612958/pexels-photo-8612958.jpeg?auto=compress&cs=tinysrgb&w=1600',
            'https://images.pexels.com/photos/8471973/pexels-photo-8471973.jpeg?auto=compress&cs=tinysrgb&w=1600',
        ];

        $prestasiItems = $achievements->values()->map(function ($item, $index) use ($resolveImage, $prestasiFallbackImages) {
            $image = $resolveImage($item->photo_url) ?: $prestasiFallbackImages[$index % count($prestasiFallbackImages)];

            return [
                'title' => $item->title,
                'label' => 'PRESTASI',
                'meta' => \Illuminate\Support\Str::limit(strip_tags($item->description ?: 'Prestasi membanggakan TK AZ-ZAHRA.'), 120),
                'year' => $item->year ?: '-',
                'image' => $image,
            ];
        })->all();

        if (count($prestasiItems) === 0) {
            // DUMMY-CONTENT: Konten prestasi fallback saat tabel prestasi masih kosong.
            $prestasiItems = [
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

        $prestasiSlides = $prestasiItems;
        if (count($prestasiItems) > 1) {
            $firstPrestasi = $prestasiItems[0];
            $lastPrestasi = $prestasiItems[count($prestasiItems) - 1];
            $prestasiSlides = array_merge([$lastPrestasi], $prestasiItems, [$firstPrestasi]);
        }
    @endphp

    <div class="layout-container flex w-full flex-col">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-5">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="@container">
                    <div class="@[480px]:p-4">
                        {{-- DUMMY-CONTENT: Background hero profil masih gambar placeholder statis. --}}
                        <div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 rounded-lg items-center justify-center p-8 text-center relative overflow-hidden group"
                            style='background-image: linear-gradient(rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 100%), url("{{ asset("storage/images/bagus2.jpeg") }}");'>
                            <div class="flex flex-col gap-4 z-10 max-w-[700px]">
                                <h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl @[480px]:leading-tight">
                                    PROFIL {{ strtoupper($schoolName) }}
                                </h1>
                                <h2 class="text-white/90 text-base font-medium leading-relaxed @[480px]:text-lg">
                                    {{ $schoolDescription ?: 'Membangun Generasi Cerdas dan Ceria. Kami hadir sebagai rumah kedua yang aman dan nyaman bagi buah hati Anda.' }}
                                </h2>
                            </div>
                            <a href="#visi-misi"
                                class="flex z-10 min-w-[84px] max-w-[480px] items-center justify-center overflow-hidden rounded-full h-12 px-8 bg-primary hover:bg-primary-dark hover:scale-105 transition-all text-white text-base font-bold leading-normal tracking-[0.015em] shadow-lg">
                                <span class="truncate">Pelajari Lebih Lanjut</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="layout-container flex w-full flex-col bg-background-light dark:bg-background-dark">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-10">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="text-center mb-10">
                    <h2 class="text-text-main-light dark:text-text-main-dark text-3xl font-bold leading-tight tracking-[-0.015em]">Perjalanan Kami</h2>
                    <p class="text-text-secondary-light dark:text-text-secondary-dark mt-2">Langkah demi langkah kami membangun mimpi.</p>
                </div>
                {{-- DUMMY-CONTENT: Timeline sejarah sekolah masih hardcoded dan belum mengambil data timeline dinamis. --}}
                <div class="grid grid-cols-[60px_1fr] gap-x-4 px-4">
                    <div class="flex flex-col items-center gap-1 pt-3">
                        <div class="flex items-center justify-center size-10 rounded-full bg-primary/20 text-primary">
                            <span class="material-symbols-outlined">flag</span>
                        </div>
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-full grow min-h-[40px]"></div>
                    </div>
                    <div class="flex flex-1 flex-col py-3 pb-8">
                        <p class="text-primary text-sm font-bold tracking-wider uppercase mb-1">2010</p>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold leading-normal">Berdiri di Jakarta</h3>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark text-base font-normal leading-normal">TK Ceria Mandiri resmi didirikan dengan angkatan pertama sebanyak 20 siswa.</p>
                    </div>

                    <div class="flex flex-col items-center gap-1">
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-4"></div>
                        <div class="flex items-center justify-center size-10 rounded-full bg-primary/20 text-primary">
                            <span class="material-symbols-outlined">storefront</span>
                        </div>
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-full grow min-h-[40px]"></div>
                    </div>
                    <div class="flex flex-1 flex-col py-3 pb-8">
                        <p class="text-primary text-sm font-bold tracking-wider uppercase mb-1">2015</p>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold leading-normal">Pindah ke Gedung Baru</h3>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark text-base font-normal leading-normal">Pindah ke fasilitas yang lebih luas dengan taman bermain outdoor dan perpustakaan.</p>
                    </div>

                    <div class="flex flex-col items-center gap-1">
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-4"></div>
                        <div class="flex items-center justify-center size-10 rounded-full bg-primary/20 text-primary">
                            <span class="material-symbols-outlined">trophy</span>
                        </div>
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-full grow min-h-[40px]"></div>
                    </div>
                    <div class="flex flex-1 flex-col py-3 pb-8">
                        <p class="text-primary text-sm font-bold tracking-wider uppercase mb-1">2020</p>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold leading-normal">Akreditasi A</h3>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark text-base font-normal leading-normal">Mendapatkan pengakuan resmi dari BAN-PAUD dengan predikat memuaskan.</p>
                    </div>

                    <div class="flex flex-col items-center gap-1 pb-3">
                        <div class="w-[2px] bg-[#dde5f0] dark:bg-[#34425f] h-4"></div>
                        <div class="flex items-center justify-center size-10 rounded-full bg-primary text-white">
                            <span class="material-symbols-outlined fill-1">star</span>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col py-3">
                        <p class="text-primary text-sm font-bold tracking-wider uppercase mb-1">2024</p>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold leading-normal">Penghargaan Sekolah Ramah Anak</h3>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark text-base font-normal leading-normal">Diakui sebagai institusi yang mengutamakan keamanan dan kebahagiaan peserta didik.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="visi-misi" class="layout-container flex w-full flex-col">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-10">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="flex flex-col gap-10 px-4 py-6 @container">
                    <div class="flex flex-col gap-4 text-center items-center">
                        <h2 class="text-text-main-light dark:text-text-main-dark tracking-light text-[32px] font-bold leading-tight max-w-[720px]">Visi &amp; Misi</h2>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark text-base font-normal leading-normal max-w-[720px]">Kami berkomitmen untuk memberikan fondasi pendidikan terbaik bagi buah hati Anda, mempersiapkan mereka untuk masa depan yang gemilang.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-1 gap-5 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] p-8 flex-col items-start hover:shadow-lg transition-shadow">
                            <div class="size-12 rounded-full bg-[#e6f7f8] dark:bg-primary/25 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined !text-[28px]">visibility</span>
                            </div>
                            <div class="flex flex-col gap-2">
                                <h3 class="text-text-main-light dark:text-text-main-dark text-xl font-bold leading-tight">Visi Kami</h3>
                                <div class="text-text-secondary-light dark:text-text-secondary-dark text-base leading-relaxed">
                                    {!! \App\Support\CmsContent::toSafeHtml($profile?->vision) ?: 'Menjadi TK terbaik yang membentuk karakter anak yang cerdas, ceria, dan mandiri.' !!}
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-1 gap-5 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] p-8 flex-col items-start hover:shadow-lg transition-shadow">
                            <div class="size-12 rounded-full bg-primary/10 dark:bg-secondary/30 flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined !text-[28px]">rocket_launch</span>
                            </div>
                            <div class="flex flex-col gap-2">
                                <h3 class="text-text-main-light dark:text-text-main-dark text-xl font-bold leading-tight">Misi Kami</h3>
                                <div class="text-text-secondary-light dark:text-text-secondary-dark text-base leading-relaxed">
                                    {!! \App\Support\CmsContent::toSafeHtml($profile?->mission) ?: 'Menciptakan lingkungan belajar yang aman, menyenangkan, dan inovatif untuk mengoptimalkan tumbuh kembang anak usia dini.' !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="layout-container flex w-full flex-col bg-white dark:bg-[#1f2937]" id="tim-pengajar">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-20">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1 px-4">
                <div class="flex flex-col gap-4 text-center items-center mb-12">
                    <h2 class="text-text-main-light dark:text-text-main-dark text-3xl font-bold">Tim Pengajar Kami</h2>
                    <p class="text-text-secondary-light dark:text-text-secondary-dark text-base max-w-[600px]">Dididik dengan kasih sayang oleh tenaga profesional yang berpengalaman di bidang pendidikan anak usia dini.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @forelse ($teachersList as $teacher)
                        @php
                            $teacherPhoto = $resolveImage($teacher->photo_url);
                        @endphp
                        <div class="flex flex-col items-center bg-background-light dark:bg-background-dark p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f] text-center hover:scale-105 hover:shadow-xl hover:shadow-primary/20 transition-all duration-300">
                            <div class="mb-4 p-1 rounded-full border-2 border-primary">
                                <div class="size-24 rounded-full overflow-hidden bg-gray-200">
                                    @if ($teacherPhoto)
                                        <img alt="{{ $teacher->name }}" class="w-full h-full object-cover" src="{{ $teacherPhoto }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center"><span class="material-symbols-outlined text-4xl text-gray-300">person</span></div>
                                    @endif
                                </div>
                            </div>
                            <h3 class="text-text-main-light dark:text-text-main-dark font-bold text-lg">{{ $teacher->name }}</h3>
                            <p class="text-primary font-medium text-sm mb-3">{{ $teacher->position ?: 'Guru' }}</p>
                            <div class="flex gap-1 text-primary">
                                <span class="material-symbols-outlined !text-[18px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[18px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[18px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[18px] fill-1">star</span>
                                <span class="material-symbols-outlined !text-[18px] fill-1">star</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center rounded-lg border border-[#dde5f0] dark:border-[#34425f] p-8">
                            <p class="text-text-secondary-light dark:text-text-secondary-dark">Data tim pengajar belum tersedia.</p>
                        </div>
                    @endforelse
                </div>

                @if ($hasMoreTeachers)
                    <div class="mt-8 text-center">
                        <a href="{{ route('guru.staff') }}"
                            class="inline-flex items-center justify-center rounded-full h-11 px-6 bg-primary text-white font-bold hover:bg-primary-dark transition-colors">
                            Lihat Semua Guru &amp; Staff
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="layout-container flex w-full flex-col" id="prestasi">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-16">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1 px-4">
                <div class="flex flex-col gap-6">
                    <div class="flex flex-col gap-2">
                        <h2 class="text-text-main-light dark:text-text-main-dark text-2xl font-bold">Prestasi &amp; Sertifikasi</h2>
                        <p class="text-text-secondary-light dark:text-text-secondary-dark">Bukti dedikasi kami dalam menjaga kualitas pendidikan.</p>
                    </div>

                    @include('partials.prestasi-carousel', [
                        'prestasiItems' => $prestasiItems,
                        'prestasiSlides' => $prestasiSlides,
                        'keyPrefix' => 'profil-prestasi',
                        'size' => 'default',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
