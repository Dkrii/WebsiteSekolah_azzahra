@extends('layouts.app')

@section('title', 'Syarat dan Ketentuan - ' . (($layoutProfile ?? null)?->name ?? 'Website Sekolah'))

@section('content')
<section class="px-4 md:px-10 lg:px-16 py-12 max-w-4xl mx-auto">
    <h1 class="text-3xl font-black text-navy dark:text-white mb-6">Syarat dan Ketentuan</h1>
    {{-- DUMMY-CONTENT: Isi syarat dan ketentuan masih statis dan belum terhubung ke editor halaman legal. --}}
    <div class="bg-white dark:bg-navy border border-neutral dark:border-background-dark-soft rounded-xl p-6 md:p-8 space-y-4">
        <p class="text-text-muted dark:text-gray-300">
            Dengan menggunakan website ini, Anda setuju untuk menggunakan informasi dan layanan secara wajar dan bertanggung jawab.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Informasi di website dapat diperbarui sewaktu-waktu sesuai kebutuhan operasional sekolah.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Pengisian formulir pendaftaran harus menggunakan data yang benar, lengkap, dan dapat dipertanggungjawabkan.
        </p>
        <p class="text-text-muted dark:text-gray-300">
            Sekolah berhak melakukan verifikasi terhadap data yang dikirim melalui website.
        </p>
    </div>
</section>
@endsection
