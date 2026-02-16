@extends('layouts.app')

@section('title', 'TK Ceria Mandiri - Program Page')

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };

        $agendaItems = $events->take(3);
        $ekskulItems = $ekskuls->take(5);

        // DUMMY-CONTENT: Konten tab kurikulum masih statis sampai editor CMS untuk section ini tersedia.
        $curriculumTabs = [
            'merdeka' => [
                'label' => 'Kurikulum Merdeka',
                'image' => asset('storage/images/belajar.jpeg'),
                'badge_icon' => 'verified',
                'badge_label' => 'Terakreditasi A',
                'badge_subtitle' => 'Pembelajaran yang berpusat pada siswa',
                'focus_title' => 'Fokus Utama',
                'focus_icon' => 'local_library',
                'points' => [
                    [
                        'title' => 'Pembelajaran Berpusat pada Anak',
                        'description' => 'Metode yang menyesuaikan kebutuhan dan minat unik setiap siswa untuk hasil maksimal.',
                    ],
                    [
                        'title' => 'Pengembangan Karakter Holistik',
                        'description' => 'Menanamkan nilai moral, empati, dan kemandirian sejak dini melalui pembiasaan.',
                    ],
                    [
                        'title' => 'Project-Based Learning',
                        'description' => 'Mendorong berpikir kritis dan kreativitas melalui proyek nyata yang menyenangkan.',
                    ],
                ],
            ],
            'montessori' => [
                'label' => 'Pendekatan Montessori',
                'image' => asset('storage/images/kegiatan.jpeg'),
                'badge_icon' => 'lightbulb',
                'badge_label' => 'Hands-on Learning',
                'badge_subtitle' => 'Anak belajar dari eksplorasi mandiri',
                'focus_title' => 'Prinsip Montessori',
                'focus_icon' => 'tips_and_updates',
                'points' => [
                    [
                        'title' => 'Lingkungan yang Tertata',
                        'description' => 'Ruang kelas disusun agar anak mudah memilih aktivitas belajar secara mandiri.',
                    ],
                    [
                        'title' => 'Kemandirian dan Disiplin Positif',
                        'description' => 'Anak dibimbing untuk bertanggung jawab atas pilihan dan aktivitas hariannya.',
                    ],
                    [
                        'title' => 'Sensori dan Motorik Halus',
                        'description' => 'Kegiatan praktik langsung membantu perkembangan fokus, koordinasi, dan problem solving.',
                    ],
                ],
            ],
        ];

        $academicCalendar = $events
            ->filter(fn ($item) => $item->event_date)
            ->sortBy('event_date')
            ->groupBy(fn ($item) => $item->event_date->format('Y-m'))
            ->take(6)
            ->map(function ($monthEvents) {
                $monthStart = $monthEvents->first()->event_date->copy()->startOfMonth();
                $eventDates = [];

                foreach ($monthEvents as $monthEvent) {
                    $day = (int) $monthEvent->event_date->format('j');
                    if (! array_key_exists($day, $eventDates)) {
                        $eventDates[$day] = \Illuminate\Support\Str::limit($monthEvent->title, 12, '');
                    }
                }

                return [
                    'year' => (int) $monthStart->format('Y'),
                    'month' => (int) $monthStart->format('n') - 1,
                    'events' => $eventDates,
                ];
            })
            ->values()
            ->all();

        if (count($academicCalendar) === 0) {
            $today = now();
            $academicCalendar = [
                [
                    'year' => (int) $today->format('Y'),
                    'month' => (int) $today->format('n') - 1,
                    'events' => [],
                ],
            ];
        }
    @endphp

    <div class="relative w-full">
        <div class="px-4 md:px-10 lg:px-16 flex justify-center py-5 lg:py-10">
            <div class="flex flex-col max-w-[1280px] w-full">
                {{-- DUMMY-CONTENT: Hero background program masih gambar placeholder statis. --}}
                <div class="rounded-2xl overflow-hidden relative min-h-[400px] flex items-center justify-center p-8 lg:p-16"
                    style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url('{{ asset('storage/images/bagus.jpeg') }}'); background-size: cover; background-position: center;">
                    <div class="relative z-10 text-center max-w-3xl">
                        <span class="inline-block px-4 py-1.5 rounded-full bg-white/20 backdrop-blur-sm text-white text-xs font-bold tracking-wider mb-4 border border-white/30 uppercase">Pendidikan Berkualitas</span>
                        <h1 class="text-white text-4xl md:text-5xl lg:text-6xl font-black leading-tight tracking-tight mb-6">PROGRAM &amp; KEGIATAN BELAJAR</h1>
                        <p class="text-white/90 text-lg md:text-xl font-medium leading-relaxed max-w-2xl mx-auto mb-8">Membangun Generasi Cerdas &amp; Ceria dengan metode pembelajaran yang menyenangkan dan berpusat pada anak.</p>
                        <div class="flex flex-wrap justify-center gap-4">
                            <a href="#jadwal-harian" class="flex items-center justify-center rounded-full h-12 px-8 bg-primary hover:bg-primary-dark transition-colors text-white text-base font-bold shadow-lg">Lihat Jadwal</a>
                            <a href="{{ route('kontak') }}" class="flex items-center justify-center rounded-full h-12 px-8 bg-white/10 hover:bg-white/20 backdrop-blur-md transition-colors text-white border border-white/40 text-base font-bold">Hubungi Kami</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="px-4 md:px-10 lg:px-16 flex justify-center py-12 bg-white dark:bg-[#0f172a]">
        <div class="max-w-[1280px] w-full flex flex-col gap-16">
            <section class="flex flex-col gap-8"
                x-data="{
                    activeCurriculum: 'merdeka',
                    tabs: @js($curriculumTabs),
                }">
                <div class="text-center">
                    <h2 class="text-3xl md:text-4xl font-bold text-text-dark dark:text-white mb-4">Kurikulum Kami</h2>
                    <p class="text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">Kami menggabungkan standar nasional dengan pendekatan internasional untuk hasil terbaik bagi buah hati Anda.</p>
                </div>

                <div class="w-full max-w-4xl mx-auto bg-gray-50 dark:bg-gray-800/50 p-2 rounded-full border border-gray-100 dark:border-gray-700 flex relative">
                    <template x-for="(tab, key) in tabs" :key="`tab-${key}`">
                        <button type="button"
                            @click="activeCurriculum = key"
                            class="flex-1 py-3 px-6 rounded-full text-sm md:text-base transition-all"
                            :class="activeCurriculum === key
                                ? 'font-bold text-[#24324a] bg-white shadow-sm ring-1 ring-black/5'
                                : 'font-medium text-gray-500 dark:text-gray-400 hover:text-[#24324a] dark:hover:text-white'">
                            <span x-text="tab.label"></span>
                        </button>
                    </template>
                </div>

                <div class="grid md:grid-cols-2 gap-12 items-center mt-4">
                    <div class="order-2 md:order-1 relative rounded-2xl overflow-hidden h-[400px]">
                        <img alt="Learning Activity"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                            :src="tabs[activeCurriculum].image" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 text-white">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="material-symbols-outlined text-primary">verified</span>
                                <span class="font-bold text-sm uppercase tracking-wide" x-text="tabs[activeCurriculum].badge_label"></span>
                            </div>
                            <p class="text-lg font-medium" x-text="tabs[activeCurriculum].badge_subtitle"></p>
                        </div>
                    </div>

                    <div class="order-1 md:order-2 flex flex-col justify-center">
                        <h3 class="text-2xl font-bold text-text-dark dark:text-white mb-6 flex items-center gap-3">
                            <span class="bg-primary/20 text-primary p-2 rounded-lg material-symbols-outlined">local_library</span>
                            <span x-text="tabs[activeCurriculum].focus_title"></span>
                        </h3>
                        <div class="flex flex-col gap-4">
                            <template x-for="(point, pointIndex) in tabs[activeCurriculum].points" :key="`point-${activeCurriculum}-${pointIndex}`">
                                <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors group">
                                    <div class="mt-1 flex-shrink-0 size-6 rounded-full border-2 border-primary bg-primary flex items-center justify-center text-white">
                                        <span class="material-symbols-outlined text-[16px] font-bold">check</span>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-bold text-text-dark dark:text-white mb-1 group-hover:text-primary transition-colors" x-text="point.title"></h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed" x-text="point.description"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div class="mt-8 pl-4">
                            <a class="text-primary font-bold hover:underline flex items-center gap-1" href="{{ route('profil') }}">
                                Pelajari Selengkapnya
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <section id="jadwal-harian" class="bg-[#f7fcfd] dark:bg-gray-800 rounded-2xl p-8 md:p-12 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-64 h-64 bg-primary/10 rounded-full blur-3xl"></div>
                <div class="text-center mb-12 relative z-10">
                    <span class="text-primary font-bold tracking-wider uppercase text-sm">Rutinitas Harian</span>
                    <h2 class="text-3xl font-bold text-text-dark dark:text-white mt-2">Jadwal Harian Siswa</h2>
                </div>

                {{-- DUMMY-CONTENT: Blok jadwal harian ini masih hardcoded. --}}
                <div class="relative max-w-3xl mx-auto z-10">
                    <div class="absolute left-[27px] top-4 bottom-4 w-0.5 bg-gray-200 dark:bg-gray-600"></div>

                    <div class="relative flex gap-8 pb-8 group">
                        <div class="flex flex-col items-center z-10"><div class="size-14 rounded-full bg-white dark:bg-gray-700 border-4 border-primary flex items-center justify-center shadow-md"><span class="material-symbols-outlined text-primary text-2xl">wb_sunny</span></div></div>
                        <div class="flex-1 pt-2"><div class="bg-white dark:bg-gray-700 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600"><div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2"><h4 class="text-lg font-bold text-text-dark dark:text-white">Datang &amp; Main Bebas</h4><span class="text-sm font-semibold text-primary bg-primary/10 px-3 py-1 rounded-full w-fit">07:30 - 08:00</span></div><p class="text-gray-600 dark:text-gray-300 text-sm">Siswa datang disambut guru, meletakkan tas, dan bermain bebas dengan teman untuk membangun mood positif.</p></div></div>
                    </div>

                    <div class="relative flex gap-8 pb-8 group">
                        <div class="flex flex-col items-center z-10"><div class="size-14 rounded-full bg-white dark:bg-gray-700 border-4 border-primary flex items-center justify-center shadow-md"><span class="material-symbols-outlined text-primary-light text-2xl">diversity_3</span></div></div>
                        <div class="flex-1 pt-2"><div class="bg-white dark:bg-gray-700 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600"><div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2"><h4 class="text-lg font-bold text-text-dark dark:text-white">Circle Time &amp; Doa</h4><span class="text-sm font-semibold text-primary bg-primary/10 dark:bg-primary/25 px-3 py-1 rounded-full w-fit">08:00 - 08:30</span></div><p class="text-gray-600 dark:text-gray-300 text-sm">Berkumpul dalam lingkaran, bernyanyi, berdoa bersama, dan membahas tema pembelajaran hari ini.</p></div></div>
                    </div>

                    <div class="relative flex gap-8 pb-8 group">
                        <div class="flex flex-col items-center z-10"><div class="size-14 rounded-full bg-white dark:bg-gray-700 border-4 border-primary flex items-center justify-center shadow-md"><span class="material-symbols-outlined text-primary-light text-2xl">restaurant</span></div></div>
                        <div class="flex-1 pt-2"><div class="bg-white dark:bg-gray-700 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600"><div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2"><h4 class="text-lg font-bold text-text-dark dark:text-white">Snack Time (Makan Sehat)</h4><span class="text-sm font-semibold text-primary bg-primary/10 dark:bg-primary/25 px-3 py-1 rounded-full w-fit">10:00 - 10:30</span></div><p class="text-gray-600 dark:text-gray-300 text-sm">Waktu istirahat untuk makan bekal sehat bersama, mengajarkan etika makan dan kemandirian.</p></div></div>
                    </div>

                    <div class="relative flex gap-8 group">
                        <div class="flex flex-col items-center z-10"><div class="size-14 rounded-full bg-white dark:bg-gray-700 border-4 border-secondary flex items-center justify-center shadow-md"><span class="material-symbols-outlined text-secondary-light text-2xl">home</span></div></div>
                        <div class="flex-1 pt-2"><div class="bg-white dark:bg-gray-700 p-5 rounded-xl shadow-sm border border-gray-100 dark:border-gray-600"><div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2"><h4 class="text-lg font-bold text-text-dark dark:text-white">Pulang / Makan Siang</h4><span class="text-sm font-semibold text-secondary bg-secondary/15 dark:bg-secondary/25 px-3 py-1 rounded-full w-fit">11:30 - 12:00</span></div><p class="text-gray-600 dark:text-gray-300 text-sm">Persiapan pulang untuk kelas Playgroup. Makan siang bersama dan istirahat untuk siswa TK Full Day.</p></div></div>
                    </div>
                </div>
            </section>

            <section class="grid lg:grid-cols-3 gap-8" id="agenda">
                <div class="lg:col-span-1">
                    <h2 class="text-3xl font-bold text-text-dark dark:text-white mb-6">Agenda Mendatang</h2>
                    <div class="flex flex-col gap-4">
                        @forelse ($agendaItems as $item)
                            @php
                                $month = $item->event_date ? $item->event_date->translatedFormat('M') : '-';
                                $day = $item->event_date ? $item->event_date->format('d') : '-';
                            @endphp
                            <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 flex gap-4 items-center">
                                <div class="bg-primary/20 text-[#24324a] rounded-lg p-3 min-w-[70px] text-center">
                                    <span class="block text-xs font-bold uppercase">{{ $month }}</span>
                                    <span class="block text-2xl font-black">{{ $day }}</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg">{{ $item->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ $item->location ?: 'Lokasi akan diumumkan' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-xl border border-gray-200 dark:border-gray-700 p-4 text-sm text-gray-500">Belum ada agenda.</div>
                        @endforelse
                    </div>
                    <a href="{{ route('berita.index', ['category' => 'kegiatan']) }}" class="mt-6 inline-flex text-primary font-bold text-sm hover:underline">Lihat Semua Agenda</a>
                </div>

                {{-- Kalender akademik otomatis mengikuti data agenda program yang dikelola dari panel admin. --}}
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl p-6 shadow-sm"
                    x-data="{
                        monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                        calendars: @js($academicCalendar),
                        currentIndex: 0,
                        get currentCalendar() {
                            return this.calendars[this.currentIndex];
                        },
                        get monthLabel() {
                            return `${this.monthNames[this.currentCalendar.month]} ${this.currentCalendar.year}`;
                        },
                        get leadingDays() {
                            const current = this.currentCalendar;
                            return Array.from({ length: new Date(current.year, current.month, 1).getDay() }, (_, index) => index);
                        },
                        get monthDays() {
                            const current = this.currentCalendar;
                            return Array.from({ length: new Date(current.year, current.month + 1, 0).getDate() }, (_, index) => index + 1);
                        },
                        get trailingDays() {
                            const totalCells = this.leadingDays.length + this.monthDays.length;
                            const remainder = totalCells % 7;
                            if (remainder === 0) return [];
                            return Array.from({ length: 7 - remainder }, (_, index) => index);
                        },
                        previousMonth() {
                            this.currentIndex = (this.currentIndex - 1 + this.calendars.length) % this.calendars.length;
                        },
                        nextMonth() {
                            this.currentIndex = (this.currentIndex + 1) % this.calendars.length;
                        },
                        hasEvent(day) {
                            return Object.prototype.hasOwnProperty.call(this.currentCalendar.events, day);
                        },
                        eventLabel(day) {
                            const label = this.currentCalendar.events[day];
                            return typeof label === 'string' ? label : '';
                        },
                    }">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-bold" x-text="`Kalender Akademik - ${monthLabel}`">Kalender Akademik</h3>
                        <div class="flex gap-2">
                            <button type="button"
                                @click="previousMonth()"
                                class="p-2 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600 transition-colors"
                                aria-label="Bulan sebelumnya">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </button>
                            <button type="button"
                                @click="nextMonth()"
                                class="p-2 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600 transition-colors"
                                aria-label="Bulan berikutnya">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 gap-2 text-center mb-2">
                        <span class="text-sm font-medium text-gray-400">Min</span>
                        <span class="text-sm font-medium text-gray-400">Sen</span>
                        <span class="text-sm font-medium text-gray-400">Sel</span>
                        <span class="text-sm font-medium text-gray-400">Rab</span>
                        <span class="text-sm font-medium text-gray-400">Kam</span>
                        <span class="text-sm font-medium text-gray-400">Jum</span>
                        <span class="text-sm font-medium text-gray-400">Sab</span>
                    </div>
                    <div class="grid grid-cols-7 gap-2">
                        <template x-for="blankDay in leadingDays" :key="`blank-${currentIndex}-${blankDay}`">
                            <span class="p-2 h-14 md:h-20 border border-transparent"></span>
                        </template>

                        <template x-for="day in monthDays" :key="`day-${currentIndex}-${day}`">
                            <div class="p-2 h-14 md:h-20 border border-gray-100 dark:border-gray-700 rounded-lg flex flex-col items-start justify-start transition-colors"
                                :class="hasEvent(day) ? 'bg-primary/10 border-primary' : 'hover:bg-gray-50 dark:hover:bg-gray-700'">
                                <span class="text-sm font-semibold"
                                    :class="hasEvent(day) ? 'text-primary' : 'text-gray-700 dark:text-gray-200'"
                                    x-text="day"></span>

                                <template x-if="hasEvent(day) && eventLabel(day)">
                                    <span class="w-full mt-auto text-[10px] leading-tight text-primary font-medium truncate px-0.5" x-text="eventLabel(day)"></span>
                                </template>
                                <template x-if="hasEvent(day) && !eventLabel(day)">
                                    <span class="w-2 h-2 rounded-full bg-primary mt-auto ml-auto"></span>
                                </template>
                            </div>
                        </template>

                        <template x-for="trail in trailingDays" :key="`trail-${currentIndex}-${trail}`">
                            <span class="p-2 h-14 md:h-20 border border-transparent"></span>
                        </template>
                    </div>
                </div>
            </section>

            <section>
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-text-dark dark:text-white mb-3">Ekskul Seru</h2>
                    <p class="text-gray-600 dark:text-gray-300 max-w-xl mx-auto">Kami menyediakan berbagai kegiatan ekstrakurikuler untuk menyalurkan bakat dan hobi anak Anda.</p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    @forelse ($ekskulItems as $ekskul)
                        @php
                            $ekskulPhoto = $resolveImage($ekskul->photo_url);
                        @endphp
                        <div class="flex flex-col items-center group cursor-pointer">
                            <div class="size-32 rounded-full overflow-hidden mb-4 border-4 border-transparent group-hover:border-primary transition-all shadow-lg">
                                @if ($ekskulPhoto)
                                    <img alt="{{ $ekskul->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" src="{{ $ekskulPhoto }}">
                                @else
                                    <div class="w-full h-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center"><span class="material-symbols-outlined text-4xl text-gray-400">sports_soccer</span></div>
                                @endif
                            </div>
                            <h4 class="font-bold text-lg text-text-dark dark:text-white group-hover:text-primary transition-colors">{{ $ekskul->name }}</h4>
                        </div>
                    @empty
                        <div class="col-span-full text-center rounded-xl border border-gray-200 dark:border-gray-700 p-8 text-sm text-gray-500">Data ekskul belum tersedia.</div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
