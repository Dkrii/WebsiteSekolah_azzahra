@extends('layouts.app')

@section('title', ($profile->name ?? 'Sekolah') . ' - Hubungi Kami')

@section('content')
    @php
        $schoolName = $profile->name ?? 'sekolah kami';
        $phoneRaw = $profile->phone ?? '(021) 789-1234';
        $phoneHref = preg_replace('/[^0-9+]/', '', $phoneRaw);
        $whatsappRaw = $profile->whatsapp ?? config('services.school_contact.whatsapp', '6285720924343');
        $whatsappHref = preg_replace('/[^0-9]/', '', $whatsappRaw);
        $email = $profile->email ?? config('services.school_contact.email', 'azzahraislamicfoundation@gmail.com');
        $address = $profile->address ?? 'Jl. Melati Indah No. 123, Kebayoran Baru, Jakarta Selatan, 12160';
        $mapsUrl = config('services.school_contact.maps_url', 'https://maps.app.goo.gl/wAd4a798kqNeu1Nh9?g_st=aw');
        $mapsEmbedUrl = 'https://www.google.com/maps?q=' . urlencode($address) . '&output=embed';
        // DUMMY-CONTENT: Format jam operasional default dipakai jika data belum diisi dari CMS.
        $hours = $profile->operating_hours ?? [
            'weekday' => 'Senin - Jumat: 07:00 - 14:00',
            'saturday' => 'Sabtu: 08:00 - 12:00 (Janji Temu)',
        ];
    @endphp

    <!-- Hero Section -->
    <div class="layout-container flex w-full flex-col">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-5">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="@container">
                    <div class="@[480px]:p-4">
                        {{-- DUMMY-CONTENT: Background hero kontak masih menggunakan gambar placeholder statis. --}}
                        <div class="flex min-h-[360px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 rounded-lg items-center justify-center p-8 text-center relative overflow-hidden"
                            style='background-image: linear-gradient(rgba(0, 0, 0, 0.4) 0%, rgba(0, 0, 0, 0.6) 100%), url("{{ asset("storage/images/image.png") }}");'>
                            <div class="flex flex-col gap-4 z-10 max-w-[700px]">
                                <h1
                                    class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl @[480px]:leading-tight">
                                    HUBUNGI KAMI
                                </h1>
                                <h2 class="text-white/90 text-base font-medium leading-relaxed @[480px]:text-lg">
                                    Kami siap membantu Anda. Jangan ragu untuk menghubungi kami untuk informasi lebih lanjut
                                    tentang {{ $schoolName }}.
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Info Cards -->
    <div class="layout-container flex w-full flex-col bg-background-light dark:bg-background-dark">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-10">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
                    <!-- Phone Card -->
                    <div
                        class="flex flex-col items-center bg-white dark:bg-[#1f2937] p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f] text-center hover:shadow-lg transition-shadow">
                        <div class="size-14 rounded-full bg-[#e7f6fa] flex items-center justify-center text-[#0e93a7] mb-4">
                            <span class="material-symbols-outlined !text-[32px]">call</span>
                        </div>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold mb-2">Telepon</h3>
                        <a href="tel:{{ $phoneHref }}"
                            class="text-primary hover:underline text-base">
                            {{ $phoneRaw }}
                        </a>
                    </div>

                    <!-- WhatsApp Card -->
                    <div
                        class="flex flex-col items-center bg-white dark:bg-[#1f2937] p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f] text-center hover:shadow-lg transition-shadow">
                        <div
                            class="size-14 rounded-full bg-[#e9f9ef] flex items-center justify-center text-[#25D366] mb-4">
                            <i class="fa-brands fa-whatsapp text-[32px]"></i>
                        </div>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold mb-2">WhatsApp</h3>
                        <a href="https://wa.me/{{ $whatsappHref }}"
                            target="_blank" class="text-primary hover:underline text-base">
                            {{ $whatsappRaw }}
                        </a>
                    </div>

                    <!-- Email Card -->
                    <div
                        class="flex flex-col items-center bg-white dark:bg-[#1f2937] p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f] text-center hover:shadow-lg transition-shadow">
                        <div
                            class="size-14 rounded-full bg-[#fef1ef] flex items-center justify-center text-[#e14b35] mb-4">
                            <i class="fa-solid fa-envelope text-[28px]"></i>
                        </div>
                        <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold mb-2">Email</h3>
                        <a href="mailto:{{ $email }}"
                            class="text-primary hover:underline text-base break-all">
                            {{ $email }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Form & Address Section -->
    <div class="layout-container flex w-full flex-col">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-10">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 px-4">
                    <!-- Contact Form -->
                    <div class="flex flex-col">
                        <h2 class="text-text-main-light dark:text-text-main-dark text-2xl font-bold mb-6">Kirim Pesan
                        </h2>

                        @if (session('success'))
                            <div
                                class="bg-primary/20 dark:bg-primary/25 border border-primary dark:border-primary text-primary dark:text-primary-light px-4 py-3 rounded-lg mb-6 flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary dark:text-primary-light">check_circle</span>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('kontak.store') }}" method="POST" class="flex flex-col gap-4">
                            @csrf

                            <!-- Name -->
                            <div>
                                <label for="name"
                                    class="text-text-main-light dark:text-text-main-dark text-sm font-medium mb-2 block">
                                    Nama Lengkap <span class="text-secondary">*</span>
                                </label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] text-text-main-light dark:text-text-main-dark focus:outline-none focus:ring-2 focus:ring-primary @error('name') border-secondary @enderror"
                                    placeholder="Masukkan nama lengkap Anda">
                                @error('name')
                                    <p class="text-secondary text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="text-text-main-light dark:text-text-main-dark text-sm font-medium mb-2 block">
                                    Email
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] text-text-main-light dark:text-text-main-dark focus:outline-none focus:ring-2 focus:ring-primary @error('email') border-secondary @enderror"
                                    placeholder="email@example.com">
                                @error('email')
                                    <p class="text-secondary text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone"
                                    class="text-text-main-light dark:text-text-main-dark text-sm font-medium mb-2 block">
                                    Nomor Telepon/WhatsApp
                                </label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] text-text-main-light dark:text-text-main-dark focus:outline-none focus:ring-2 focus:ring-primary @error('phone') border-secondary @enderror"
                                    placeholder="0812-xxxx-xxxx">
                                @error('phone')
                                    <p class="text-secondary text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Subject -->
                            <div>
                                <label for="subject"
                                    class="text-text-main-light dark:text-text-main-dark text-sm font-medium mb-2 block">
                                    Subjek
                                </label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] text-text-main-light dark:text-text-main-dark focus:outline-none focus:ring-2 focus:ring-primary @error('subject') border-secondary @enderror"
                                    placeholder="Perihal pesan Anda">
                                @error('subject')
                                    <p class="text-secondary text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Message -->
                            <div>
                                <label for="message"
                                    class="text-text-main-light dark:text-text-main-dark text-sm font-medium mb-2 block">
                                    Pesan <span class="text-secondary">*</span>
                                </label>
                                <textarea id="message" name="message" rows="5" required
                                    class="w-full px-4 py-3 rounded-lg border border-[#dde5f0] dark:border-[#34425f] bg-white dark:bg-[#1f2937] text-text-main-light dark:text-text-main-dark focus:outline-none focus:ring-2 focus:ring-primary resize-none @error('message') border-secondary @enderror"
                                    placeholder="Tuliskan pesan Anda di sini...">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="text-secondary text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark hover:scale-105 transition-all text-white font-bold py-3 px-6 rounded-full shadow-lg">
                                <span class="material-symbols-outlined">send</span>
                                <span>Kirim Pesan</span>
                            </button>
                        </form>
                    </div>

                    <!-- Address & Operating Hours -->
                    <div class="flex flex-col gap-6">
                        <!-- Address -->
                        <div
                            class="bg-white dark:bg-[#1f2937] p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f]">
                            <div class="flex items-start gap-4">
                                <div
                                    class="size-12 rounded-full bg-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                                    <span class="material-symbols-outlined !text-[28px]">location_on</span>
                                </div>
                                <div>
                                    <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold mb-2">Alamat
                                        Sekolah</h3>
                                    <p
                                        class="text-text-secondary-light dark:text-text-secondary-dark text-base leading-relaxed">
                                        {{ $address }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Operating Hours -->
                        <div
                            class="bg-white dark:bg-[#1f2937] p-6 rounded-lg border border-[#dde5f0] dark:border-[#34425f]">
                            <div class="flex items-start gap-4">
                                <div
                                    class="size-12 rounded-full bg-primary/20 flex items-center justify-center text-primary flex-shrink-0">
                                    <span class="material-symbols-outlined !text-[28px]">schedule</span>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-text-main-light dark:text-text-main-dark text-lg font-bold mb-3">Jam
                                        Operasional</h3>
                                    <div class="space-y-2">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="material-symbols-outlined text-primary !text-[20px]">check_circle</span>
                                            <p class="text-text-secondary-light dark:text-text-secondary-dark text-sm">
                                                {{ $hours['weekday'] ?? 'Senin - Jumat: 07:00 - 14:00' }}
                                            </p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="material-symbols-outlined text-primary !text-[20px]">check_circle</span>
                                            <p class="text-text-secondary-light dark:text-text-secondary-dark text-sm">
                                                {{ $hours['saturday'] ?? 'Sabtu: 08:00 - 12:00 (Janji Temu)' }}
                                            </p>
                                        </div>
                                        @if (isset($hours['sunday']))
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="material-symbols-outlined text-primary !text-[20px]">check_circle</span>
                                                <p class="text-text-secondary-light dark:text-text-secondary-dark text-sm">
                                                    {{ $hours['sunday'] }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Action Buttons -->
                        <div class="flex flex-col gap-3">
                            <a href="https://wa.me/{{ $whatsappHref }}?text=Halo%20{{ urlencode($profile->name ?? 'Sekolah') }},%20saya%20ingin%20bertanya%20tentang%20pendaftaran"
                                target="_blank"
                                class="flex items-center justify-center gap-2 bg-[#14c254] hover:bg-[#2ad669] transition-colors text-white font-bold py-3 px-6 rounded-full shadow-lg">
                                <i class="fa-brands fa-whatsapp text-[18px]"></i>
                                <span>Chat via WhatsApp</span>
                            </a>
                            <a href="{{ route('pendaftaran') }}"
                                class="flex items-center justify-center gap-2 bg-primary hover:bg-primary-dark transition-all text-white font-bold py-3 px-6 rounded-full shadow-lg">
                                <span class="material-symbols-outlined">edit_note</span>
                                <span>Daftar Sekarang</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="layout-container flex w-full flex-col bg-background-light dark:bg-background-dark">
        <div class="px-4 md:px-10 lg:px-16 flex flex-1 justify-center py-10">
            <div class="layout-content-container flex flex-col max-w-[960px] flex-1">
                <h2 class="text-text-main-light dark:text-text-main-dark text-2xl font-bold mb-6 px-4 text-center">Lokasi
                    Kami</h2>
                <div class="px-4 mb-4 text-center">
                    <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full bg-primary text-white px-5 py-2.5 font-semibold hover:bg-primary-dark transition-colors">
                        <span class="material-symbols-outlined text-[18px]">map</span>
                        Buka di Google Maps
                    </a>
                </div>
                <div class="rounded-lg overflow-hidden border border-[#dde5f0] dark:border-[#34425f] mx-4">
                    <iframe
                        src="{{ $mapsEmbedUrl }}"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection
