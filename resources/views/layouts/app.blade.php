<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title', 'Website Sekolah')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/logo-sekolah/logo.jpeg') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/logo-sekolah/logo.jpeg') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#FF77B7",
                        "primary-light": "#FF9ECD",
                        "primary-dark": "#E2559E",
                        "secondary": "#FFD1E6",
                        "secondary-light": "#FFF1F7",
                        "accent": "#FFC4DF",
                        "background-light": "#FFD1E6",
                        "background-soft": "#FFF1F7",
                        "background-dark": "#0f172a",
                        "background-dark-soft": "#1f2937",
                        "navy": "#C9478E",
                        "neutral": "#EAEAEA",
                        "text-main-light": "#1F1F1F",
                        "text-main-dark": "#f4f7ff",
                        "text-dark": "#1F1F1F",
                        "text-light": "#FFF6FA",
                        "text-secondary-light": "#6B5863",
                        "text-secondary-dark": "#aeb8cf",
                        "text-main": "#1F1F1F",
                        "text-muted": "#6B5863",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.95rem",
                        "lg": "1.2rem",
                        "xl": "1.6rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style>
        html {
            scroll-behavior: smooth;
            overscroll-behavior-y: none;
        }

        body {
            overscroll-behavior-y: none;
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e3e8fb;
        }

        ::-webkit-scrollbar-thumb {
            background: #85d4dc;
            border-radius: 4px;
        }

        body.app-surface {
            background: radial-gradient(circle at 8% 0%, rgba(31, 37, 86, 0.22), transparent 46%),
                radial-gradient(circle at 92% 12%, rgba(133, 212, 220, 0.2), transparent 42%),
                linear-gradient(180deg, #f5f7ff 0%, #eef3ff 100%);
        }

        .dark body.app-surface {
            background: linear-gradient(180deg, #0f172a 0%, #111b31 100%);
        }

        :where(a, button) {
            transition: color 0.3s ease, background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s ease;
        }

        .social-btn {
            width: 2.6rem;
            height: 2.6rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            border: 1px solid rgba(226, 232, 240, 0.25);
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.42);
        }

        .social-btn i {
            font-size: 1.05rem;
            line-height: 1;
        }

        .social-btn:hover {
            transform: translateY(-2px) scale(1.04);
        }

        .social-btn--instagram:hover {
            border-color: transparent;
            color: #fff;
            background: linear-gradient(135deg, #f9ce34 5%, #ee2a7b 50%, #6228d7 100%);
            box-shadow: 0 0 20px rgba(238, 42, 123, 0.35);
        }

        .social-btn--whatsapp:hover {
            color: #25D366;
            border-color: rgba(37, 211, 102, 0.68);
            box-shadow: 0 0 20px rgba(37, 211, 102, 0.28);
        }

        .social-btn--facebook:hover {
            color: #1877F2;
            border-color: rgba(24, 119, 242, 0.7);
            box-shadow: 0 0 20px rgba(24, 119, 242, 0.26);
        }

        .social-btn--youtube:hover {
            color: #FF0000;
            border-color: rgba(255, 0, 0, 0.72);
            box-shadow: 0 0 20px rgba(255, 0, 0, 0.24);
        }

        .social-btn--tiktok:hover {
            color: #fff;
            background: #0b0b0b;
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 0 18px rgba(37, 244, 238, 0.2), 0 0 22px rgba(254, 44, 85, 0.2);
        }

        .social-btn--tiktok:hover i {
            text-shadow: 1px 0 #25F4EE, -1px 0 #FE2C55;
        }

        .material-symbols-outlined {
            line-height: 1;
            vertical-align: middle;
            font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24;
        }

        .icon-sem {
            color: var(--icon-color, #6e7891) !important;
            transition: transform 0.3s ease, filter 0.3s ease, color 0.3s ease, background-color 0.3s ease, box-shadow 0.3s ease;
            will-change: transform, filter;
        }

        .icon-sem-bubble {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.05em;
            height: 2.05em;
            border-radius: 9999px;
            background: var(--icon-bg, rgba(110, 120, 145, 0.12));
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.18);
        }

        .icon-sem-star {
            --icon-color: #facc15;
            --icon-bg: rgba(250, 204, 21, 0.14);
            --icon-glow: rgba(250, 204, 21, 0.32);
        }

        .icon-sem-trophy {
            --icon-color: #f59e0b;
            --icon-bg: rgba(245, 158, 11, 0.14);
            --icon-glow: rgba(245, 158, 11, 0.3);
        }

        .icon-sem-education {
            --icon-color: #1e3a8a;
            --icon-bg: rgba(30, 58, 138, 0.12);
            --icon-glow: rgba(30, 58, 138, 0.28);
        }

        .icon-sem-literacy {
            --icon-color: #2f855a;
            --icon-bg: rgba(47, 133, 90, 0.13);
            --icon-glow: rgba(47, 133, 90, 0.26);
        }

        .icon-sem-health {
            --icon-color: #ef6b7a;
            --icon-bg: rgba(239, 107, 122, 0.14);
            --icon-glow: rgba(239, 107, 122, 0.28);
        }

        .icon-sem-environment {
            --icon-color: #22a45a;
            --icon-bg: rgba(34, 164, 90, 0.14);
            --icon-glow: rgba(34, 164, 90, 0.28);
        }

        .icon-sem-contact {
            --icon-color: #0e93a7;
            --icon-bg: rgba(14, 147, 167, 0.12);
            --icon-glow: rgba(14, 147, 167, 0.26);
        }

        .icon-sem-location {
            --icon-color: #ef4444;
            --icon-bg: rgba(239, 68, 68, 0.14);
            --icon-glow: rgba(239, 68, 68, 0.28);
        }

        .icon-sem-security {
            --icon-color: #5858cf;
            --icon-bg: rgba(88, 88, 207, 0.14);
            --icon-glow: rgba(88, 88, 207, 0.3);
        }

        .icon-sem-idea {
            --icon-color: #ffffff;
            --icon-bg: rgba(247, 178, 49, 0.14);
            --icon-glow: rgba(247, 178, 49, 0.3);
        }

        .icon-sem-community {
            --icon-color: #14b8a6;
            --icon-bg: rgba(20, 184, 166, 0.14);
            --icon-glow: rgba(20, 184, 166, 0.28);
        }

        .icon-sem-info {
            --icon-color: #4f79d6;
            --icon-bg: rgba(79, 121, 214, 0.13);
            --icon-glow: rgba(79, 121, 214, 0.27);
        }

        .icon-sem-creative {
            --icon-color: #d95788;
            --icon-bg: rgba(217, 87, 136, 0.14);
            --icon-glow: rgba(217, 87, 136, 0.28);
        }

        .icon-sem:hover,
        a:hover .icon-sem,
        button:hover .icon-sem,
        .group:hover .icon-sem {
            transform: scale(1.08);
            filter: drop-shadow(0 0 10px var(--icon-glow, rgba(110, 120, 145, 0.26)));
        }

        @media (prefers-reduced-motion: reduce) {
            .icon-sem,
            .icon-sem:hover,
            a:hover .icon-sem,
            button:hover .icon-sem,
            .group:hover .icon-sem {
                transition: none;
                transform: none;
                filter: none;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/pink-theme.css') }}">
</head>

<body class="app-surface font-display bg-background-light dark:bg-background-dark text-text-main-light dark:text-text-main-dark">
    @php
        $layoutData = $layoutProfile ?? null;
        $schoolName = 'AZ-ZAHRA';
        // DUMMY-CONTENT: Fallback profil dipakai saat data sekolah belum diisi dari CMS.
        $schoolDescriptionRaw = filled($layoutData?->description)
            ? (string) $layoutData->description
            : 'Membentuk generasi cerdas, berkarakter, dan bahagia untuk masa depan yang gemilang.';
        $schoolDescription = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($schoolDescriptionRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
        $schoolAddress = $layoutData?->address ?? 'Jl. Mawar Indah No. 10, Jakarta Selatan, Indonesia';
        $schoolPhone = $layoutData?->phone ?? '+62 812-3456-7890';
        $schoolPhoneHref = preg_replace('/[^0-9+]/', '', $schoolPhone);
        $schoolEmail = $layoutData?->email ?? config('services.school_contact.email', 'azzahraislamicfoundation@gmail.com');
        $schoolWhatsapp = $layoutData?->whatsapp ?? config('services.school_contact.whatsapp', '6285720924343');
        $schoolWhatsappHref = preg_replace('/[^0-9]/', '', $schoolWhatsapp);
        $schoolLogo = null;
        // DUMMY-CONTENT: Path logo manual untuk fallback sementara sebelum manajemen media dipusatkan.
        $manualLogoRelativePath = 'logo-sekolah/logo.jpeg';

        if (file_exists(storage_path('app/public/' . $manualLogoRelativePath))) {
            $schoolLogo = asset('storage/' . $manualLogoRelativePath);
        } elseif (! empty($layoutData?->logo_url)) {
            $schoolLogo = \App\Support\MediaUrl::resolve($layoutData->logo_url);
        } elseif (file_exists(public_path('images/logo-az-zahra.png'))) {
            $schoolLogo = asset('images/logo-az-zahra.png');
        }

        // DUMMY-CONTENT: URL social media fallback; ubah di .env atau CMS saat akun resmi sudah tersedia.
        $socialInstagram = config('services.school_social.instagram');
        $socialTiktok = config('services.school_social.tiktok');
        $socialFacebook = config('services.school_social.facebook');
    @endphp

    <header x-data="{ mobileMenuOpen: false }"
        class="sticky top-0 z-50 flex items-center justify-between border-b border-neutral/70 bg-background-light/85 dark:bg-background-dark/85 shadow-[0_10px_30px_-24px_rgba(36,50,74,0.5)] backdrop-blur-xl px-6 py-3 lg:px-16 {{ request()->routeIs('home') ? 'home-nav-pink' : '' }}">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex items-center justify-center size-12 rounded-full bg-white ring-1 ring-primary/20 overflow-hidden">
                    @if ($schoolLogo)
                        <img src="{{ $schoolLogo }}" alt="Logo {{ $schoolName }}" class="w-full h-full object-contain p-1 bg-white/90 rounded-full">
                    @else
                        <span class="material-symbols-outlined text-[24px] text-primary">school</span>
                    @endif
                </div>
                <h2 class="text-text-main-light dark:text-text-main-dark text-lg font-bold leading-tight tracking-[-0.015em]">{{ $schoolName }}</h2>
            </a>
        </div>

        <div class="hidden lg:flex flex-1 justify-end gap-6 items-center">
            <nav class="flex items-center gap-6">
                <a href="{{ route('home') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Beranda</a>
                <a href="{{ route('profil') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('profil') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Profil</a>
                <a href="{{ route('program') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('program') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Program</a>
                <a href="{{ route('spmb.info') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('spmb.info', 'ppdb.info') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Info SPMB</a>
                <a href="{{ route('galeri') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('galeri*') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Galeri</a>
                <a href="{{ route('berita.index') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('berita*') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Berita &amp; Kegiatan</a>
                <a href="{{ route('kontak') }}"
                    class="text-sm leading-normal transition-colors {{ request()->routeIs('kontak') ? 'text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:text-primary font-medium' }}">Kontak</a>
            </nav>
            <a href="{{ route('pendaftaran') }}"
                class="flex min-w-[84px] items-center justify-center overflow-hidden rounded-full h-10 px-6 bg-primary hover:bg-primary-dark shadow-sm hover:shadow-md text-white text-sm font-bold leading-normal tracking-[0.015em]">
                <span class="truncate">Daftar Sekarang</span>
            </a>
        </div>

        <div class="lg:hidden">
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="text-text-main-light dark:text-text-main-dark">
                <span class="material-symbols-outlined" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-transition class="absolute top-full left-0 w-full bg-background-light dark:bg-background-dark border-b border-neutral/70 dark:border-background-dark-soft lg:hidden">
            <div class="flex flex-col p-4 gap-2">
                <a href="{{ route('home') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('home') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Beranda</a>
                <a href="{{ route('profil') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('profil') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Profil</a>
                <a href="{{ route('program') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('program') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Program</a>
                <a href="{{ route('spmb.info') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('spmb.info', 'ppdb.info') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Info SPMB</a>
                <a href="{{ route('galeri') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('galeri*') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Galeri</a>
                <a href="{{ route('berita.index') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('berita*') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Berita &amp; Kegiatan</a>
                <a href="{{ route('kontak') }}" class="rounded-lg px-4 py-2 transition-colors {{ request()->routeIs('kontak') ? 'bg-primary/20 text-primary font-bold' : 'text-text-main-light dark:text-text-main-dark hover:bg-primary/15 hover:text-primary' }}">Kontak</a>
                <a href="{{ route('pendaftaran') }}" class="mt-2 rounded-full px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold text-center">Daftar Sekarang</a>
            </div>
        </div>
    </header>

    <main class="flex flex-col min-h-screen overflow-x-hidden">
        @yield('content')
    </main>

    <footer class="relative mt-16 border-t border-white/10 bg-[#0f172a] pt-16 pb-8 text-slate-300">
        <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-white/35 to-transparent"></div>
        <div class="px-6 lg:px-16 max-w-[1200px] mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12 mb-12">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center size-12 rounded-full bg-white/10 border border-white/15 overflow-hidden">
                            @if ($schoolLogo)
                                <img src="{{ $schoolLogo }}" alt="Logo {{ $schoolName }}" class="w-full h-full object-contain p-1 bg-white/90 rounded-full">
                            @else
                                <span class="material-symbols-outlined text-[20px] text-primary-light">school</span>
                            @endif
                        </div>
                        <h2 class="text-white text-lg font-bold">{{ $schoolName }}</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-slate-300/90">{{ $schoolDescription }}</p>
                </div>

                <div class="flex flex-col gap-4">
                    <h3 class="text-white font-semibold tracking-wide">Navigasi</h3>
                    <div class="flex flex-col gap-2 text-sm">
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('home') }}">Beranda</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('profil') }}">Profil</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('program') }}">Program</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('spmb.info') }}">Info SPMB</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('galeri') }}">Galeri</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('berita.index') }}">Berita &amp; Kegiatan</a>
                        <a class="text-slate-300 hover:text-primary-light" href="{{ route('kontak') }}">Kontak</a>
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <h3 class="text-white font-semibold tracking-wide">Kontak</h3>
                    <div class="flex flex-col gap-3 text-sm text-slate-300">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-[18px] mt-0.5 text-secondary-light">location_on</span>
                            <p>{{ $schoolAddress }}</p>
                        </div>
                        <a href="tel:{{ $schoolPhoneHref }}" class="flex items-center gap-3 hover:text-primary-light">
                            <span class="material-symbols-outlined text-[18px] text-secondary-light">call</span>{{ $schoolPhone }}
                        </a>
                        <a href="mailto:{{ $schoolEmail }}" class="flex items-center gap-3 hover:text-primary-light break-all">
                            <span class="material-symbols-outlined text-[18px] text-secondary-light">mail</span>{{ $schoolEmail }}
                        </a>
                    </div>
                </div>

                <div class="flex flex-col gap-4">
                    <h3 class="text-white font-semibold tracking-wide">Social Media</h3>
                    <p class="text-sm text-slate-400">Ikuti update kegiatan sekolah melalui kanal resmi kami.</p>
                    <div class="flex flex-wrap gap-3">
                        <a aria-label="Instagram" href="{{ $socialInstagram }}" target="_blank" rel="noopener noreferrer" class="social-btn social-btn--instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a aria-label="WhatsApp" href="https://wa.me/{{ $schoolWhatsappHref }}" target="_blank" rel="noopener noreferrer" class="social-btn social-btn--whatsapp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a aria-label="TikTok" href="{{ $socialTiktok }}" target="_blank" rel="noopener noreferrer" class="social-btn social-btn--tiktok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                        <a aria-label="Facebook" href="{{ $socialFacebook }}" target="_blank" rel="noopener noreferrer" class="social-btn social-btn--facebook">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <span aria-label="YouTube" class="social-btn social-btn--youtube pointer-events-none cursor-default opacity-60" title="YouTube belum tersedia">
                            <i class="fa-brands fa-youtube"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="border-t border-white/10 pt-7 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} {{ $schoolName }}. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a class="hover:text-primary-light" href="{{ route('privacy') }}">Kebijakan Privasi</a>
                    <a class="hover:text-primary-light" href="{{ route('terms') }}">Syarat &amp; Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <a aria-label="Chat on WhatsApp"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center size-12 rounded-full bg-[#25D366] text-white shadow-xl hover:-translate-y-1 hover:shadow-2xl transition-all"
        href="https://wa.me/{{ $schoolWhatsappHref }}" target="_blank" rel="noopener noreferrer">
        <svg fill="currentColor" height="26" viewbox="0 0 24 24" width="26" xmlns="http://www.w3.org/2000/svg">
            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"></path>
        </svg>
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const semanticByName = {
                star: 'star',
                grade: 'star',
                workspace_premium: 'trophy',
                emoji_events: 'trophy',
                military_tech: 'trophy',
                school: 'education',
                child_care: 'education',
                badge: 'education',
                article: 'education',
                how_to_reg: 'education',
                edit_note: 'education',
                menu_book: 'literacy',
                local_library: 'literacy',
                book: 'literacy',
                library_books: 'literacy',
                photo_library: 'literacy',
                security: 'security',
                lock: 'security',
                verified: 'security',
                health_and_safety: 'health',
                favorite: 'health',
                monitor_heart: 'health',
                eco: 'environment',
                forest: 'environment',
                park: 'environment',
                toys: 'environment',
                call: 'contact',
                phone: 'contact',
                chat: 'contact',
                mail: 'contact',
                send: 'contact',
                location_on: 'location',
                place: 'location',
                pin_drop: 'location',
                lightbulb: 'idea',
                wb_sunny: 'idea',
                tips_and_updates: 'idea',
                rocket_launch: 'idea',
                format_quote: 'idea',
                visibility: 'idea',
                diversity_3: 'community',
                groups: 'community',
                group: 'community',
                family_restroom: 'community',
                people: 'community',
                storefront: 'community',
                calendar_today: 'info',
                schedule: 'info',
                person: 'info',
                public: 'info',
                search: 'info',
                share: 'info',
                info: 'info',
                check: 'environment',
                check_circle: 'environment',
                flag: 'trophy',
                trophy: 'trophy',
                photo_camera: 'creative',
                image: 'creative',
                sports_soccer: 'community',
                restaurant: 'health',
                home: 'education'
            };

            const bubbleSizePattern = /(?:^|\s)(text-(?:2xl|3xl|4xl|5xl|6xl)|!text-\[\d+px\]|text-\[(?:2[8-9]|[3-9]\d)px\])/;

            const hasSizedRoundedParent = (icon) => {
                const parent = icon.parentElement;
                if (!parent) return false;
                const cls = parent.className || '';
                return /rounded/.test(cls) && /(?:^|\s)(size-|w-\d|h-\d|w-\[|h-\[)/.test(cls);
            };

            const inColoredAction = (icon) => {
                const action = icon.closest('a,button');
                if (!action) return false;
                const cls = action.className || '';
                return /bg-|text-white|text-main-dark/.test(cls);
            };

            document.querySelectorAll('.material-symbols-outlined').forEach((icon) => {
                const iconName = icon.textContent.trim();
                const semantic = semanticByName[iconName];
                if (!semantic) return;

                // Preserve explicit foreground in solid CTA buttons.
                if (inColoredAction(icon) && !['location_on', 'call', 'mail', 'chat'].includes(iconName)) return;

                icon.classList.add('icon-sem', `icon-sem-${semantic}`);

                if (!hasSizedRoundedParent(icon) && bubbleSizePattern.test(icon.className || '')) {
                    icon.classList.add('icon-sem-bubble');
                }
            });
        });
    </script>
</body>

</html>
