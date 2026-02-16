@extends('layouts.app')

@section('title', 'Kebijakan Privasi - ' . (($layoutProfile ?? null)?->name ?? 'Website Sekolah'))

@section('content')
<section class="px-4 md:px-10 lg:px-16 py-12 max-w-4xl mx-auto">
    <h1 class="text-3xl font-black text-navy dark:text-white mb-6">Kebijakan Privasi</h1>
    {{-- DUMMY-CONTENT: Isi kebijakan privasi masih statis dan belum terhubung ke editor halaman legal. --}}
    <div class="bg-white dark:bg-navy border border-neutral dark:border-background-dark-soft rounded-xl p-6 md:p-8 space-y-4">
        <p class="text-text-muted dark:text-gray-300">
            Kami menjaga kerahasiaan data pribadi pengunjung dan calon peserta didik yang dikirim melalui formulir di website ini.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Data yang Anda kirim hanya digunakan untuk kebutuhan komunikasi, proses pendaftaran, dan peningkatan layanan sekolah.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Kami tidak memperjualbelikan atau membagikan data pribadi kepada pihak ketiga tanpa izin, kecuali diwajibkan oleh peraturan perundang-undangan.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Untuk pertanyaan terkait privasi data, silakan hubungi kami melalui halaman kontak.
        </p>
    </div>
</section>
@endsection
