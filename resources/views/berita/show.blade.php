@extends('layouts.app')

@section('title', $article->title . ' - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };
    @endphp

    <!-- Breadcrumb -->
    <div class="bg-background-soft dark:bg-navy border-b border-neutral dark:border-background-dark-soft">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex text-sm font-medium text-text-muted dark:text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a>
                <span class="mx-2">/</span>
                <a href="{{ route('berita.index') }}" class="hover:text-primary transition-colors">Berita</a>
                <span class="mx-2">/</span>
                <span class="text-navy dark:text-white truncate max-w-xs">{{ Str::limit($article->title, 50) }}</span>
            </nav>
        </div>
    </div>

    <!-- Article Content -->
    <article class="py-16 bg-white dark:bg-navy">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <header class="mb-10 text-center">
                @php
                    $categoryColors = [
                        'kegiatan' => 'bg-primary',
                        'prestasi' => 'bg-primary',
                        'pengumuman' => 'bg-primary',
                    ];
                    $categoryColor = $categoryColors[$article->category] ?? 'bg-primary';
                @endphp
                <div
                    class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-wider text-white uppercase {{ $categoryColor }} rounded-full">
                    {{ ucfirst($article->category) }}
                </div>
                @if ($article->is_featured)
                    <div class="inline-block px-3 py-1 mb-4 ml-2 text-xs font-bold tracking-wider text-white uppercase bg-accent rounded-full">
                        Unggulan
                    </div>
                @endif
                <h1 class="text-3xl md:text-5xl font-bold text-navy dark:text-white mb-6 leading-tight">
                    {{ $article->title }}
                </h1>
                <div class="flex items-center justify-center gap-6 text-text-muted dark:text-gray-400 text-sm">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">calendar_today</span>
                        <span>{{ \Carbon\Carbon::parse($article->published_at)->format('d F Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">person</span>
                        {{-- DUMMY-CONTENT: Penulis artikel masih statis dan belum mengambil data user author dari CMS. --}}
                        <span>Admin Sekolah</span>
                    </div>
                </div>
            </header>

            @if ($article->thumbnail_url)
                @php
                    $articleThumbnail = $resolveImage($article->thumbnail_url);
                @endphp
                <div class="rounded-3xl overflow-hidden shadow-lg mb-12">
                    <img src="{{ $articleThumbnail }}"
                        alt="{{ $article->title }}" 
                        class="w-full h-auto object-cover"
                        onerror="this.src='https://placehold.co/1200x600/e2e8f0/64748b?text=No+Image'">
                </div>
            @endif

            <div class="prose prose-lg prose-slate dark:prose-invert mx-auto max-w-none">
                {!! \App\Support\CmsContent::toSafeHtml($article->content) !!}
            </div>

            <!-- Share Buttons -->
            <div class="mt-16 pt-8 border-t border-gray-100 dark:border-gray-800 flex items-center justify-between flex-wrap gap-4">
                <span class="font-bold text-navy dark:text-white">Bagikan Berita Ini:</span>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank"
                        rel="noopener noreferrer"
                        class="w-10 h-10 rounded-full bg-[#1877F2] text-white flex items-center justify-center hover:opacity-90 transition-opacity"
                        title="Bagikan ke Facebook">
                        <i class="fa-brands fa-facebook-f text-sm"></i>
                    </a>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' - ' . request()->url()) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-10 h-10 rounded-full bg-[#25D366] text-white flex items-center justify-center hover:opacity-90 transition-opacity"
                        title="Bagikan ke WhatsApp">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="w-10 h-10 rounded-full bg-[#0f172a] text-white flex items-center justify-center hover:opacity-90 transition-opacity"
                        title="Bagikan ke X">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </a>
                </div>
            </div>
        </div>
    </article>

    <!-- Related News -->
    @if ($related->count() > 0)
        <section class="py-16 bg-background-light dark:bg-background-dark border-t border-gray-100 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-navy dark:text-white mb-8">Berita Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($related as $item)
                        <article
                            class="group bg-white dark:bg-navy rounded-xl overflow-hidden border border-neutral dark:border-background-dark-soft hover:shadow-xl hover:shadow-primary/5 transition-all duration-300">
                            <div class="relative h-48 overflow-hidden">
                                @if ($item->thumbnail_url)
                                    @php
                                        $relatedThumbnail = $resolveImage($item->thumbnail_url);
                                    @endphp
                                    <img alt="{{ $item->title }}"
                                        class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
                                        src="{{ $relatedThumbnail }}"
                                        onerror="this.src='https://placehold.co/400x300/e2e8f0/64748b?text=No+Image'" />
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-primary/10 to-accent/10 flex items-center justify-center">
                                        <span class="material-symbols-outlined text-6xl text-primary/30">article</span>
                                    </div>
                                @endif
                                <div class="absolute top-4 left-4">
                                    @php
                                        $relatedCategoryColor = $categoryColors[$item->category] ?? 'bg-primary';
                                    @endphp
                                    <span class="{{ $relatedCategoryColor }} text-white text-xs font-bold px-3 py-1 rounded-full shadow-sm capitalize">
                                        {{ ucfirst($item->category) }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3 gap-2">
                                    <span class="material-symbols-outlined text-sm">calendar_today</span>
                                    <span>{{ \Carbon\Carbon::parse($item->published_at)->format('d M Y') }}</span>
                                </div>
                                <h3
                                    class="text-lg font-bold text-navy dark:text-white mb-3 group-hover:text-primary transition-colors line-clamp-2">
                                    {{ $item->title }}
                                </h3>
                                <p class="text-text-muted dark:text-gray-300 text-sm line-clamp-2 mb-4">
                                    {{ Str::limit(strip_tags($item->content), 100) }}
                                </p>
                                <a class="inline-flex items-center text-primary font-semibold hover:text-primary group/link"
                                    href="{{ route('berita.show', $item->slug) }}">
                                    Baca Selengkapnya
                                    <span
                                        class="material-symbols-outlined text-sm ml-1 transform group-hover/link:translate-x-1 transition-transform">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                
                <div class="text-center mt-12">
                    <a href="{{ route('berita.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        Lihat Semua Berita
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </a>
                </div>
            </div>
        </section>
    @endif
@endsection
