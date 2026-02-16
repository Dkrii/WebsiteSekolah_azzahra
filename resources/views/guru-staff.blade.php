@extends('layouts.app')

@section('title', 'Guru & Staff - ' . (($profile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        $resolveImage = static function (?string $path): ?string {
            if (! $path) {
                return null;
            }

            return \App\Support\MediaUrl::resolve($path);
        };
    @endphp

    <section class="px-4 md:px-10 lg:px-16 py-12">
        <div class="max-w-[1200px] mx-auto">
            <div class="text-center mb-10">
                <span class="inline-flex items-center gap-2 rounded-full border border-primary/30 bg-white px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-primary">
                    Tim Pengajar
                </span>
                <h1 class="mt-4 text-3xl md:text-4xl font-black text-text-main-light">Guru &amp; Staff Kami</h1>
                <p class="mt-3 text-text-muted max-w-2xl mx-auto">
                    Kenali tim pendidik profesional yang mendampingi tumbuh kembang anak setiap hari.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse ($teachers as $teacher)
                    @php
                        $teacherPhoto = $resolveImage($teacher->photo_url);
                    @endphp
                    <article class="h-full rounded-2xl border border-neutral bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-primary/20">
                        <div class="flex flex-col items-center text-center h-full">
                            <div class="mb-4 p-1 rounded-full border-2 border-primary">
                                <div class="size-24 rounded-full overflow-hidden bg-gray-100">
                                    @if ($teacherPhoto)
                                        <img src="{{ $teacherPhoto }}" alt="{{ $teacher->name }}" class="h-full w-full object-cover">
                                    @else
                                        <div class="h-full w-full flex items-center justify-center">
                                            <span class="material-symbols-outlined text-4xl text-gray-300">person</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <h2 class="text-lg font-bold text-text-main-light">{{ $teacher->name }}</h2>
                            <p class="text-sm font-semibold text-primary mt-1">{{ $teacher->position ?: 'Guru' }}</p>
                            <p class="text-sm text-text-muted mt-3">
                                {{ strip_tags($teacher->bio ?: 'Profil guru akan segera diperbarui.') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-neutral bg-white p-10 text-center">
                        <p class="text-text-muted">Data guru dan staff belum tersedia.</p>
                    </div>
                @endforelse
            </div>

            @if ($teachers->hasPages())
                <div class="mt-10">
                    {{ $teachers->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
