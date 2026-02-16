@extends('layouts.app')

@section('title', $album->title . ' - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @php
        $coverUrl = \App\Support\MediaUrl::resolve($album->effective_cover_url);

        $photoItems = $photos
            ->getCollection()
            ->map(function ($photo) use ($album) {
                return [
                    'url' => \App\Support\MediaUrl::resolve($photo->photo_url),
                    'caption' => $photo->caption ?: $album->title,
                ];
            })
            ->filter(fn ($item) => filled($item['url']))
            ->values();
    @endphp

    <section class="px-4 md:px-10 lg:px-16 pt-8 pb-5 max-w-7xl mx-auto">
        <a href="{{ route('galeri') }}"
            class="inline-flex items-center gap-2 rounded-full border border-primary/25 bg-white/90 px-4 py-2 text-primary font-semibold shadow-sm hover:bg-primary/10 transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            Kembali ke Galeri
        </a>
    </section>

    <section class="px-4 md:px-10 lg:px-16 pb-8 max-w-7xl mx-auto">
        <div class="relative overflow-hidden rounded-3xl border border-white/40 bg-white shadow-[0_18px_45px_-30px_rgba(24,44,84,0.45)]">
            <div class="absolute -top-20 -right-20 size-52 rounded-full bg-primary/15 blur-3xl pointer-events-none"></div>
            <div class="grid lg:grid-cols-[1.1fr,0.9fr] relative z-10">
                <div class="relative min-h-[280px] md:min-h-[400px] lg:min-h-[480px] bg-slate-100">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $album->title }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/45 via-black/10 to-transparent"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-accent/20 flex items-center justify-center">
                            <span class="material-symbols-outlined text-7xl text-primary/35">image</span>
                        </div>
                    @endif
                </div>

                <div class="p-6 md:p-8 lg:p-10 flex flex-col justify-center">
                    <div class="flex flex-wrap items-center gap-2.5 mb-5">
                        @if ($album->category)
                            <span class="rounded-full bg-primary/12 px-3 py-1.5 text-xs font-bold text-primary">{{ $album->category }}</span>
                        @endif
                        <span class="rounded-full bg-[#eef2fb] px-3 py-1.5 text-xs font-semibold text-[#4b6289]">
                            {{ $album->event_date ? $album->event_date->translatedFormat('d F Y') : '-' }}
                        </span>
                        <span class="rounded-full bg-[#eef2fb] px-3 py-1.5 text-xs font-semibold text-[#4b6289]">
                            {{ $album->photos_count }} foto
                        </span>
                        <span class="rounded-full bg-[#eef2fb] px-3 py-1.5 text-xs font-semibold text-[#4b6289]">
                            {{ $album->videos_count }} video
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black text-navy leading-tight mb-4">{{ $album->title }}</h1>
                    <p class="text-text-muted leading-relaxed mb-7">
                        {{ $album->description ?: 'Dokumentasi kegiatan sekolah dalam momen yang seru, hangat, dan penuh keceriaan.' }}
                    </p>

                    <div class="inline-flex rounded-full border border-[#d9e4f8] bg-[#f5f8ff] p-1 w-fit">
                        <a href="{{ route('galeri.show', ['slug' => $album->slug, 'tab' => 'foto']) }}"
                            class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeTab === 'foto' ? 'bg-primary text-white shadow-sm' : 'text-[#54698f] hover:bg-white' }}">
                            Foto
                        </a>
                        <a href="{{ route('galeri.show', ['slug' => $album->slug, 'tab' => 'video']) }}"
                            class="px-4 py-2 rounded-full text-sm font-semibold {{ $activeTab === 'video' ? 'bg-primary text-white shadow-sm' : 'text-[#54698f] hover:bg-white' }}">
                            Video
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="px-4 md:px-10 lg:px-16 pb-14 max-w-7xl mx-auto">
        @if ($activeTab === 'foto')
            @if ($photoItems->isEmpty())
                <div class="rounded-2xl border border-neutral bg-white py-14 text-center">
                    <span class="material-symbols-outlined text-5xl text-gray-300">photo_library</span>
                    <h3 class="mt-3 text-xl font-black text-navy">Belum Ada Foto</h3>
                    <p class="mt-1 text-text-muted">Foto album ini akan tampil setelah diunggah dari panel admin.</p>
                </div>
            @else
                <div x-data='galleryLightbox(@json($photoItems))' class="space-y-5">
                    <div class="flex items-end justify-between gap-3">
                        <h2 class="text-2xl md:text-[2rem] font-black text-navy leading-tight">Koleksi Foto</h2>
                        <span class="text-sm font-semibold text-[#536a90]">Halaman {{ $photos->currentPage() }} dari {{ $photos->lastPage() }}</span>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-5">
                        @foreach ($photoItems as $index => $photo)
                            <button type="button"
                                @click="open({{ $index }})"
                                class="group relative overflow-hidden rounded-2xl border border-white/30 bg-white shadow-[0_14px_28px_-22px_rgba(22,45,86,0.55)] focus:outline-none focus:ring-2 focus:ring-primary/70">
                                <img src="{{ $photo['url'] }}" alt="{{ $photo['caption'] }}"
                                    class="h-44 md:h-56 w-full object-cover transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/65 via-black/0 to-transparent opacity-85"></div>
                                <div class="absolute bottom-0 left-0 right-0 p-3.5 text-left">
                                    <p class="text-white text-sm font-semibold leading-tight line-clamp-2">{{ $photo['caption'] }}</p>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $photos->appends(['tab' => 'foto'])->links() }}
                    </div>

                    <div x-show="isOpen"
                        x-transition.opacity.duration.180ms
                        x-cloak
                        @keydown.window.escape="close()"
                        class="fixed inset-0 z-[100] p-3 md:p-6">
                        <div class="absolute inset-0 bg-[#0b1632]/88 backdrop-blur-sm" @click="close()"></div>

                        <div class="relative z-10 h-full w-full flex items-center justify-center">
                            <button type="button"
                                @click="close()"
                                class="absolute top-2 right-2 md:top-4 md:right-4 size-10 rounded-full bg-white/90 text-navy font-bold shadow hover:bg-white">
                                <span class="material-symbols-outlined text-[20px]">close</span>
                            </button>

                            <button type="button"
                                @click="prev()"
                                class="absolute left-1 md:left-5 size-10 md:size-11 rounded-full bg-white/90 text-navy shadow hover:bg-white">
                                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                            </button>

                            <figure class="max-w-6xl w-full mx-auto px-8 md:px-16">
                                <img :src="items[current].url"
                                    :alt="items[current].caption"
                                    class="max-h-[70vh] md:max-h-[78vh] w-full object-contain rounded-2xl bg-[#101b3c] shadow-2xl">
                                <figcaption class="mt-3 flex flex-col md:flex-row items-start md:items-center justify-between gap-2 text-white">
                                    <p class="text-sm md:text-base font-semibold" x-text="items[current].caption"></p>
                                    <p class="text-xs md:text-sm text-white/70">
                                        <span x-text="current + 1"></span>/<span x-text="items.length"></span>
                                    </p>
                                </figcaption>
                            </figure>

                            <button type="button"
                                @click="next()"
                                class="absolute right-1 md:right-5 size-10 md:size-11 rounded-full bg-white/90 text-navy shadow hover:bg-white">
                                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        @else
            @if ($videos->isEmpty())
                <div class="rounded-2xl border border-neutral bg-white py-14 text-center">
                    <span class="material-symbols-outlined text-5xl text-gray-300">smart_display</span>
                    <h3 class="mt-3 text-xl font-black text-navy">Belum Ada Video</h3>
                    <p class="mt-1 text-text-muted">Video album ini akan tampil setelah link video ditambahkan dari panel admin.</p>
                </div>
            @else
                <div class="space-y-5">
                    <div class="flex items-end justify-between gap-3">
                        <h2 class="text-2xl md:text-[2rem] font-black text-navy leading-tight">Koleksi Video</h2>
                        <span class="text-sm font-semibold text-[#536a90]">Halaman {{ $videos->currentPage() }} dari {{ $videos->lastPage() }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-6">
                        @foreach ($videos as $video)
                            @php
                                $embedUrl = $video->embed_url;
                                $platform = ucfirst($video->platform);
                            @endphp
                            <article class="rounded-2xl border border-white/40 bg-white overflow-hidden shadow-[0_12px_26px_-20px_rgba(22,45,86,0.5)]">
                                <div class="aspect-video bg-[#e8edf8]">
                                    @if ($embedUrl)
                                        <iframe
                                            src="{{ $embedUrl }}"
                                            title="{{ $video->title ?: $album->title }}"
                                            class="w-full h-full"
                                            loading="lazy"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen></iframe>
                                    @else
                                        <div class="w-full h-full flex items-center justify-center p-4 text-center">
                                            <div>
                                                <span class="material-symbols-outlined text-5xl text-[#7f95c6]">smart_display</span>
                                                <p class="mt-2 text-sm text-[#5f739f]">Preview tidak tersedia untuk platform ini.</p>
                                                <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer"
                                                    class="mt-3 inline-flex rounded-full bg-primary text-white px-4 py-1.5 text-xs font-bold">
                                                    Buka Video
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2">
                                        <h3 class="text-sm font-bold text-navy line-clamp-1">{{ $video->title ?: 'Video Album' }}</h3>
                                        <span class="text-[11px] px-2 py-1 rounded-full bg-[#eef2fb] text-[#516892] font-semibold">{{ $platform }}</span>
                                    </div>
                                    <a href="{{ $video->video_url }}" target="_blank" rel="noopener noreferrer"
                                        class="text-xs text-primary font-semibold hover:underline">
                                        Lihat URL sumber
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        {{ $videos->appends(['tab' => 'video'])->links() }}
                    </div>
                </div>
            @endif
        @endif
    </section>

    <script>
        function galleryLightbox(items) {
            return {
                items: items || [],
                isOpen: false,
                current: 0,
                open(index) {
                    this.current = index;
                    this.isOpen = true;
                    document.body.style.overflow = 'hidden';
                },
                close() {
                    this.isOpen = false;
                    document.body.style.overflow = '';
                },
                next() {
                    if (!this.items.length) return;
                    this.current = (this.current + 1) % this.items.length;
                },
                prev() {
                    if (!this.items.length) return;
                    this.current = (this.current - 1 + this.items.length) % this.items.length;
                }
            };
        }
    </script>
@endsection
