@extends('layouts.app')

@section('title', 'Galeri Kegiatan - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            return \App\Support\MediaUrl::resolve($path);
        };
    @endphp

    <style>
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>

    <section class="w-full px-4 md:px-10 lg:px-16 py-6 max-w-[1440px] mx-auto">
        <div class="@container">
            {{-- DUMMY-CONTENT: Hero galeri masih menggunakan background placeholder statis. --}}
            <div class="relative overflow-hidden rounded-3xl border border-white/40 min-h-[300px] md:min-h-[340px]">
                <div class="absolute inset-0 bg-cover bg-center"
                    style='background-image: linear-gradient(rgba(8, 24, 52, 0.25), rgba(7, 20, 44, 0.62)), url("{{ asset("storage/images/1.jpeg") }}");'>
                </div>
                <div class="absolute -top-16 -right-16 size-52 rounded-full bg-primary/30 blur-3xl"></div>
                <div class="relative z-10 flex min-h-[300px] md:min-h-[340px] items-center justify-center px-6">
                    <div class="text-center">
                        <h1 class="text-white text-4xl md:text-5xl font-black tracking-[-0.02em] drop-shadow-md">
                            Galeri Kegiatan
                        </h1>
                        <p class="text-white/90 text-sm md:text-base mt-2 max-w-2xl">
                            Dokumentasi momen belajar, bermain, dan bertumbuh bersama di lingkungan sekolah.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full px-4 md:px-10 lg:px-16 py-1 max-w-[1440px] mx-auto">
        <div class="rounded-2xl border border-white/40 bg-white/65 backdrop-blur-sm px-3 py-3">
            <div class="overflow-x-auto no-scrollbar">
                <div class="inline-flex min-w-full md:min-w-0 gap-2.5">
                    <a href="{{ route('galeri') }}"
                        class="h-10 shrink-0 inline-flex items-center justify-center rounded-full px-6 text-sm font-semibold transition-colors {{ empty($category) ? 'bg-primary text-white shadow-md shadow-primary/25' : 'bg-white text-[#223a62] border border-[#d9e2f4] hover:bg-[#f7f9ff]' }}">
                        Semua
                    </a>
                    @foreach ($categories as $categoryName)
                        <a href="{{ route('galeri', ['category' => $categoryName]) }}"
                            class="h-10 shrink-0 inline-flex items-center justify-center rounded-full px-6 text-sm font-semibold transition-colors {{ $category === $categoryName ? 'bg-primary text-white shadow-md shadow-primary/25' : 'bg-white text-[#223a62] border border-[#d9e2f4] hover:bg-[#f7f9ff]' }}">
                            {{ $categoryName }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="w-full px-4 md:px-10 lg:px-16 py-7 max-w-[1440px] mx-auto">
        @if ($albums->isEmpty())
            <div class="text-center py-16 bg-white border border-[#dfe7f6] rounded-3xl shadow-[0_12px_30px_-24px_rgba(20,40,90,0.5)]">
                <span class="material-symbols-outlined text-5xl text-[#b6c1d9]">photo_library</span>
                <h3 class="text-xl font-bold text-[#24324a] mt-3">Belum Ada Album</h3>
                <p class="text-[#63708a] mt-1">
                    @if ($category)
                        Belum ada album pada kategori "{{ $category }}".
                    @else
                        Album galeri akan tampil di sini setelah diinput dari CMS.
                    @endif
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-7">
                @foreach ($albums as $album)
                    @php
                        $coverUrl = $resolveImage($album->effective_cover_url);
                        $eventDate = $album->event_date ? $album->event_date->translatedFormat('d M Y') : 'Tanggal belum diisi';
                    @endphp
                    <a href="{{ route('galeri.show', $album->slug) }}" class="group">
                        <article class="h-full rounded-3xl overflow-hidden border border-white/40 bg-white shadow-[0_18px_42px_-30px_rgba(22,45,86,0.45)] transition-all duration-300 group-hover:-translate-y-1.5 group-hover:shadow-[0_30px_58px_-34px_rgba(22,45,86,0.55)]">
                            <div class="relative aspect-[4/3] bg-[#e8edf8] overflow-hidden">
                                @if ($coverUrl)
                                    <img src="{{ $coverUrl }}" alt="{{ $album->title }}"
                                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                        onerror="this.style.display='none';this.nextElementSibling.classList.remove('hidden');">
                                    <div class="hidden absolute inset-0 bg-gradient-to-br from-[#dde8ff] to-[#cddcfc] items-center justify-center">
                                        <div class="text-center">
                                            <span class="material-symbols-outlined text-5xl text-[#7f95c6]">image</span>
                                            <p class="mt-1 text-xs font-semibold text-[#5f739f]">Sampul tidak tersedia</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#dde8ff] to-[#cddcfc] flex items-center justify-center">
                                        <div class="text-center">
                                            <span class="material-symbols-outlined text-5xl text-[#7f95c6]">image</span>
                                            <p class="mt-1 text-xs font-semibold text-[#5f739f]">Sampul belum diunggah</p>
                                        </div>
                                    </div>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-black/55 via-black/10 to-transparent"></div>
                                <span class="absolute top-3 left-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-bold text-[#27406c]">
                                    {{ $album->category ?: 'Album' }}
                                </span>
                            </div>
                            <div class="p-4 md:p-5">
                                <h3 class="text-[#23365b] text-xl font-black leading-tight line-clamp-2 group-hover:text-primary transition-colors">
                                    {{ $album->title }}
                                </h3>
                                <div class="mt-3 flex items-center gap-2 text-sm text-[#6a7896]">
                                    <span class="material-symbols-outlined text-[16px]">calendar_today</span>
                                    <span>{{ $eventDate }}</span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-2 text-sm font-semibold text-[#5074bf]">
                                    <span class="material-symbols-outlined text-[16px]">photo_library</span>
                                    <span>{{ $album->photos_count }} Foto</span>
                                    <span class="text-[#8aa1cf]">|</span>
                                    <span>{{ $album->videos_count }} Video</span>
                                </div>
                            </div>
                        </article>
                    </a>
                @endforeach
            </div>

            @if ($albums->hasPages())
                <div class="mt-10">
                    {{ $albums->withQueryString()->links() }}
                </div>
            @endif
        @endif
    </section>

    @if ($videoHighlights->isNotEmpty())
        <section class="w-full px-4 md:px-10 lg:px-16 py-11 mt-2 mb-10 max-w-[1440px] mx-auto">
            <div class="rounded-3xl border border-white/40 bg-white px-5 md:px-8 py-7 md:py-9 shadow-[0_16px_42px_-28px_rgba(22,45,86,0.42)]">
                <div class="flex flex-col gap-8">
                    <div class="flex flex-col gap-1.5 items-start md:items-center">
                        <h3 class="text-[#24324a] text-2xl md:text-3xl font-black tracking-[-0.01em]">
                            Video Highlight
                        </h3>
                        <p class="text-[#62708b] text-base">Dokumentasi acara besar dan momen spesial kami.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($videoHighlights as $highlight)
                            @php
                                $highlightCover = $resolveImage($highlight->effective_cover_url);
                            @endphp
                            <a href="{{ route('galeri.show', $highlight->slug) }}" class="group">
                                <div class="relative w-full aspect-video rounded-2xl overflow-hidden border border-[#dfe7f6]">
                                    @if ($highlightCover)
                                        <img src="{{ $highlightCover }}" alt="{{ $highlight->title }}"
                                            class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                            onerror="this.style.display='none';this.nextElementSibling.classList.remove('hidden');">
                                        <div class="hidden absolute inset-0 bg-gradient-to-br from-[#dde8ff] to-[#cddcfc]"></div>
                                    @else
                                        <div class="absolute inset-0 bg-gradient-to-br from-[#dde8ff] to-[#cddcfc]"></div>
                                    @endif
                                    <div class="absolute inset-0 bg-black/24 group-hover:bg-black/42 transition-colors flex items-center justify-center">
                                        <div class="size-16 rounded-full bg-white/90 flex items-center justify-center pl-1 text-primary shadow-xl group-hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined text-4xl">play_arrow</span>
                                        </div>
                                    </div>
                                </div>
                                <h4 class="mt-3 text-[#24324a] text-lg font-bold line-clamp-1 group-hover:text-primary transition-colors">
                                    {{ $highlight->title }}
                                </h4>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="w-full px-4 md:px-10 lg:px-16 pb-10 max-w-[1440px] mx-auto">
        <div class="rounded-full border border-white/40 bg-white/70 px-5 py-2.5 text-sm text-[#5b6b89] inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">photo_library</span>
            <span>Total {{ method_exists($albums, 'total') ? $albums->total() : $albums->count() }} album tersedia.</span>
        </div>
    </section>
@endsection
