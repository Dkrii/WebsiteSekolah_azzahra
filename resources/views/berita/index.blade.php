@extends('layouts.app')

@section('title', 'Berita & Kegiatan - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };

        $categoryNameMap = \App\Models\Berita::categoryLabels();

        $categoryBadgeMap = [
            'pengumuman' => 'bg-primary',
            'kegiatan' => 'bg-secondary',
            'prestasi' => 'bg-primary/100',
            'edukasi' => 'bg-[#5b8def]',
            'event' => 'bg-[#ff9f43]',
        ];

        $activeCategory = request('category');
        $categoryFilters = collect($categoryNameMap)
            ->map(fn (string $label, string $key) => ['key' => $key, 'label' => $label])
            ->prepend(['key' => null, 'label' => 'Semua'])
            ->values()
            ->all();
    @endphp

    <style>
        .berita-page {
            background: #f3edf2;
        }

        .berita-hero {
            background: #f3edf2;
        }

        .berita-search-shell {
            position: relative;
            background: #f0eef2;
            border: 1px solid #dddbe3;
            box-shadow: 0 16px 34px -28px rgba(28, 56, 108, 0.45);
            border-radius: 1.75rem;
            padding-bottom: 1.1rem;
        }

        .berita-search-input {
            background: #ececf0;
            color: #495670;
        }

        .berita-search-input::placeholder {
            color: #8f98ab;
        }

        .category-scroll {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .category-scroll::-webkit-scrollbar {
            width: 0;
            height: 0;
            display: none;
        }

        .berita-content-zone {
            background: #6f97d8;
        }

        .berita-follow-card {
            background: #e06fb1;
        }

        .berita-popular-card,
        .berita-article-card {
            border-radius: 2rem;
        }
    </style>

    <div class="berita-page">
    <header class="berita-hero relative pt-16 pb-20 overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-primary/5 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white dark:bg-gray-800 border border-primary/20 text-primary text-sm font-semibold mb-4 shadow-sm">
                Informasi Terkini
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-[#13284a] dark:text-white mb-6">
                Berita &amp; <span class="text-primary">Kegiatan Sekolah</span>
            </h1>
            <p class="text-lg text-[#334b74] dark:text-gray-300 max-w-2xl mx-auto mb-10">
                Ikuti perkembangan terbaru, prestasi siswa, dan keseruan kegiatan belajar mengajar di sekolah kami.
            </p>

            <div class="berita-search-shell max-w-4xl mx-auto p-2 rounded-xl dark:shadow-none flex flex-col md:flex-row items-center gap-4">
                <div class="relative flex-grow w-full md:w-auto">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 transform -translate-y-1/2 text-[#4f79d6]">search</span>
                    <input
                        class="berita-search-input w-full pl-12 pr-4 py-3 border-none rounded-lg dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary/50"
                        placeholder="Cari berita atau kegiatan..." type="text" id="search-input" />
                </div>
                <div class="category-scroll flex gap-2 overflow-x-auto w-full md:w-auto pb-2 md:pb-0 px-2 md:px-0">
                    @foreach ($categoryFilters as $filter)
                        @php
                            $isActive = ($filter['key'] === null && ! $activeCategory) || ($filter['key'] !== null && $activeCategory === $filter['key']);
                            $filterUrl = $filter['key'] ? route('berita.index', ['category' => $filter['key']]) : route('berita.index');
                        @endphp
                        <a href="{{ $filterUrl }}"
                            class="px-5 py-2.5 rounded-full text-sm font-medium whitespace-nowrap transition-colors {{ $isActive ? 'bg-primary text-white shadow-md shadow-primary/25 border border-primary/40' : 'bg-[#f4f4f6] dark:bg-gray-700 hover:bg-white dark:hover:bg-gray-600 border border-[#d1d3da] dark:border-gray-600 text-[#4d586c] dark:text-gray-200' }}">
                            {{ $filter['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    <div class="berita-content-zone">
    <section class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 w-full">
        <div class="flex flex-col lg:flex-row gap-12">
            <div class="lg:w-2/3">
                @if ($articles->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="articles-container">
                        @foreach ($articles as $article)
                            @php
                                $articleThumbnail = $resolveImage($article->thumbnail_url);
                                $articleCategory = strtolower($article->category ?? 'pengumuman');
                                $articleCategoryLabel = $categoryNameMap[$articleCategory] ?? ucfirst($articleCategory);
                                $articleCategoryClass = $categoryBadgeMap[$articleCategory] ?? 'bg-primary';
                            @endphp
                            <article class="article-card berita-article-card group bg-white dark:bg-gray-800 overflow-hidden border border-gray-100 dark:border-gray-700 hover:shadow-xl hover:shadow-primary/15 transition-all duration-300 flex flex-col h-full"
                                data-title="{{ strtolower($article->title) }}" data-category="{{ $articleCategory }}">
                                <div class="relative h-56 overflow-hidden">
                                    @if ($articleThumbnail)
                                        <img alt="{{ $article->title }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500" src="{{ $articleThumbnail }}"
                                            onerror="this.src='https://placehold.co/600x400/e2e8f0/64748b?text=No+Image'" />
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-primary/15 to-primary-light/20 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-6xl text-primary/30">article</span>
                                        </div>
                                    @endif
                                    <div class="absolute top-4 left-4">
                                        <span class="{{ $articleCategoryClass }} text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm">
                                            {{ $articleCategoryLabel }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-6 flex flex-col flex-grow">
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3 gap-2">
                                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                                        <span>{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3 group-hover:text-primary transition-colors line-clamp-2">
                                        {{ $article->title }}
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-3 mb-4 flex-grow">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 150) }}
                                    </p>
                                    <a class="inline-flex items-center text-primary font-semibold hover:text-primary-dark mt-auto group/link" href="{{ route('berita.show', $article->slug) }}">
                                        Baca Selengkapnya
                                        <span class="material-symbols-outlined text-sm ml-1 transform group-hover/link:translate-x-1 transition-transform">arrow_forward</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($articles->hasPages())
                        <div class="mt-12">
                            {{ $articles->withQueryString()->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-xl border border-gray-100 dark:border-gray-700">
                        <span class="material-symbols-outlined text-6xl text-gray-300 dark:text-gray-600 mb-4">article</span>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Belum Ada Berita</h3>
                        <p class="text-gray-500 dark:text-gray-400">
                            @if ($activeCategory)
                                Belum ada konten untuk kategori "{{ $categoryNameMap[$activeCategory] ?? ucfirst($activeCategory) }}".
                            @else
                                Belum ada berita yang dipublikasikan.
                            @endif
                        </p>
                    </div>
                @endif
            </div>

            <aside class="lg:w-1/3 space-y-8">
                <div class="berita-follow-card p-6 rounded-xl border border-white/30 shadow-lg shadow-[#1e3f78]/20">
                    <h3 class="text-lg font-bold text-white dark:text-white mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined">public</span> Ikuti Kami
                    </h3>
                    <div class="grid grid-cols-3 gap-4">
                        <a class="flex flex-col items-center justify-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow-sm hover:shadow-md hover:scale-105 transition-all text-gray-700 dark:text-gray-200"
                            href="{{ config('services.school_social.instagram') }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-instagram text-[30px] mb-2 text-[#E1306C]"></i>
                            <span class="text-xs font-semibold">Instagram</span>
                        </a>
                        <a class="flex flex-col items-center justify-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow-sm hover:shadow-md hover:scale-105 transition-all text-gray-700 dark:text-gray-200"
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', ($layoutProfile ?? null)?->whatsapp ?? config('services.school_contact.whatsapp', '6285720924343')) }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-whatsapp text-[30px] mb-2 text-[#25D366]"></i>
                            <span class="text-xs font-semibold">WhatsApp</span>
                        </a>
                        <a class="flex flex-col items-center justify-center p-4 bg-white dark:bg-gray-700 rounded-lg shadow-sm hover:shadow-md hover:scale-105 transition-all text-gray-700 dark:text-gray-200"
                            href="{{ config('services.school_social.tiktok') }}"
                            target="_blank"
                            rel="noopener noreferrer">
                            <i class="fa-brands fa-tiktok text-[30px] mb-2 text-[#111827] dark:text-white"></i>
                            <span class="text-xs font-semibold">TikTok</span>
                        </a>
                    </div>
                </div>

                <div class="berita-popular-card bg-white dark:bg-gray-800 p-6 border border-gray-100 dark:border-gray-700 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6 border-l-4 border-primary pl-3">
                        Artikel Terpopuler
                    </h3>
                    <div class="flex flex-col gap-6">
                        @forelse ($popular as $item)
                            @php
                                $popularThumbnail = $resolveImage($item->thumbnail_url);
                                $popularCategory = strtolower($item->category ?? 'pengumuman');
                            @endphp
                            <a class="flex gap-4 group" href="{{ route('berita.show', $item->slug) }}">
                                <div class="flex-shrink-0 w-24 h-24 rounded-lg overflow-hidden">
                                    @if ($popularThumbnail)
                                        <img alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" src="{{ $popularThumbnail }}"
                                            onerror="this.src='https://placehold.co/96x96/e2e8f0/64748b?text=No+Image'" />
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-primary/15 to-primary-light/20 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-2xl text-primary/30">article</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-center">
                                    <span class="text-xs text-primary font-semibold mb-1">{{ $categoryNameMap[$popularCategory] ?? ucfirst($popularCategory) }}</span>
                                    <h4 class="text-sm font-bold text-gray-800 dark:text-white group-hover:text-primary transition-colors line-clamp-2">{{ $item->title }}</h4>
                                    <span class="text-xs text-gray-400 mt-2">{{ optional($item->published_at)->format('d M Y') }}</span>
                                </div>
                            </a>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada artikel populer.</p>
                        @endforelse
                    </div>
                </div>

                <div class="relative rounded-xl overflow-hidden bg-[#1f8f55] text-white p-6 text-center">
                    <div class="absolute inset-0 bg-[#166b3f] opacity-50"></div>
                    {{-- DUMMY-CONTENT: Texture background card SPMB masih memakai gambar dekoratif statis. --}}
                    <div class="absolute inset-0" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCTaBWCRLHMRdWj1ifxL5Rh904lXqP-uIyOD6-gGmC-gkBC-ZJcCNA8t1sxYCWKDIYb3nJwn28kO-PU1nDdeOVGCoBB-I1qZUupnS_55OfZaHw8tImGRAUo0rcjlLoUoyzNj7Xi3tlyI7bXVb1-jMtoZNSBVfS7vrWUhGhSD0bFdrT9MjTSt_YbOnlusdxHl7_6QKSAdpjLIZQxTvA2Anydc_DWz4nupoypXC94froKZWw7iCH4KkVJ7Uj_QUcG_T0SOOMqh_66q0E'); opacity: 0.1;"></div>
                    <div class="relative z-10">
                        <h4 class="text-xl font-bold mb-2">Informasi SPMB</h4>
                        <p class="text-sm text-[#d4f3e2] mb-4">Lihat detail biaya, alur, dan jadwal pendaftaran siswa baru.</p>
                        <a href="{{ route('spmb.info') }}" class="inline-flex px-4 py-2 bg-white text-[#1f8f55] rounded-lg text-sm font-bold hover:bg-[#ecfaf2] transition-colors">
                            Buka Info SPMB
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
    </div>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const articles = document.querySelectorAll('.article-card');

                articles.forEach((article) => {
                    const title = article.dataset.title || '';
                    article.style.display = title.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    </script>
@endsection
