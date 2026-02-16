@extends('layouts.app')

@section('title', 'Info SPMB - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        $schoolName = $profile?->name ?? (($layoutProfile ?? null)?->name ?? 'TK Ceria Mandiri');
        $phoneRaw = $profile?->phone ?? '(021) 555-0123';
        $phoneHref = preg_replace('/[^0-9+]/', '', $phoneRaw);
        $email = $profile?->email ?? config('services.school_contact.email', 'azzahraislamicfoundation@gmail.com');
        $address = $profile?->address ?? 'Jl. Pendidikan No. 123, Kota Sejahtera';
        $whatsappRaw = $profile?->whatsapp ?? config('services.school_contact.whatsapp', '6285720924343');
        $whatsappHref = preg_replace('/[^0-9]/', '', $whatsappRaw);
        $feeAcademicYear = $educationFee?->academic_year ?? ($activeAcademicYear ?? \App\Models\EducationFee::resolveAcademicYear());
        $yearParts = explode('/', (string) $feeAcademicYear);
        $yearStart = isset($yearParts[0]) && preg_match('/^\d{4}$/', $yearParts[0]) ? (int) $yearParts[0] : (int) date('Y');
        $yearEnd = isset($yearParts[1]) && preg_match('/^\d{4}$/', $yearParts[1]) ? (int) $yearParts[1] : ($yearStart + 1);
        $registrationFee = $educationFee?->registration_fee ?? 250000;
        $entranceFee = $educationFee?->entrance_fee ?? 4500000;
        $monthlyFee = $educationFee?->monthly_fee ?? 450000;
        $discountNote = $educationFee?->discount_note ?? "Diskon 10% untuk pendaftaran Gelombang 1 (s/d 31 Desember {$yearStart})";
        $installmentNote = $educationFee?->installment_note ?? '*Biaya dapat dicicil sesuai ketentuan sekolah';

        $fallbackRangeByIndex = static function (int $index) use ($yearStart, $yearEnd): string {
            return match ($index) {
                0 => "Okt - Des {$yearStart}",
                1 => "Jan - Mar {$yearEnd}",
                2 => "Apr - Mei {$yearEnd}",
                default => '-',
            };
        };

        $formatWaveRange = static function (?string $startDate, ?string $endDate, int $index) use ($fallbackRangeByIndex): string {
            if ($startDate && $endDate) {
                $start = \Carbon\Carbon::parse($startDate)->locale('id');
                $end = \Carbon\Carbon::parse($endDate)->locale('id');

                if ($start->year === $end->year) {
                    return $start->translatedFormat('M') . ' - ' . $end->translatedFormat('M Y');
                }

                return $start->translatedFormat('M Y') . ' - ' . $end->translatedFormat('M Y');
            }

            if ($startDate) {
                return 'Mulai ' . \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('d M Y');
            }

            if ($endDate) {
                return 'Sampai ' . \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('d M Y');
            }

            return $fallbackRangeByIndex($index);
        };

        $monthOptions = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $formatWaveRangeFromMonth = static function (
            ?int $startMonth,
            ?int $startYear,
            ?int $endMonth,
            ?int $endYear,
            int $index
        ) use ($monthOptions, $fallbackRangeByIndex): string {
            $startLabel = isset($monthOptions[(int) $startMonth]) ? $monthOptions[(int) $startMonth] : null;
            $endLabel = isset($monthOptions[(int) $endMonth]) ? $monthOptions[(int) $endMonth] : null;

            if ($startLabel && $endLabel && $startYear && $endYear) {
                if ((int) $startYear === (int) $endYear) {
                    return "{$startLabel} - {$endLabel} {$endYear}";
                }

                return "{$startLabel} {$startYear} - {$endLabel} {$endYear}";
            }

            return $fallbackRangeByIndex($index);
        };

        $waveData = collect($educationFees ?? [])
            ->values()
            ->map(function (\App\Models\EducationFee $fee, int $index) use ($formatWaveRangeFromMonth, $discountNote) {
                $waveNumber = (int) ($fee->sort_order ?: ($index + 1));
                $waveNumber = $waveNumber > 0 ? $waveNumber : ($index + 1);
                $waveRegistrationFee = (int) ($fee->registration_fee ?? 0);
                $waveEntranceFee = (int) ($fee->entrance_fee ?? 0);
                $waveMonthlyFee = (int) ($fee->monthly_fee ?? 0);
                $waveNote = filled($fee->discount_note ?? null)
                    ? (string) $fee->discount_note
                    : ($index === 0 ? (string) $discountNote : 'Biaya normal');

                return [
                    'label' => 'Gelombang ' . $waveNumber,
                    'range_label' => $formatWaveRangeFromMonth(
                        $fee->start_month ? (int) $fee->start_month : null,
                        $fee->start_year ? (int) $fee->start_year : null,
                        $fee->end_month ? (int) $fee->end_month : null,
                        $fee->end_year ? (int) $fee->end_year : null,
                        $index
                    ),
                    'note' => $waveNote,
                    'registration_fee' => $waveRegistrationFee,
                    'registration_fee_formatted' => 'Rp ' . number_format($waveRegistrationFee, 0, ',', '.'),
                    'entrance_fee' => $waveEntranceFee,
                    'entrance_fee_formatted' => 'Rp ' . number_format($waveEntranceFee, 0, ',', '.'),
                    'monthly_fee' => $waveMonthlyFee,
                    'monthly_fee_formatted' => 'Rp ' . number_format($waveMonthlyFee, 0, ',', '.'),
                ];
            })
            ->all();

        if (count($waveData) === 0) {
            $waveData = collect($educationFee?->resolvedWaves() ?? [])
                ->values()
                ->map(function (array $wave, int $index) use ($formatWaveRange, $registrationFee, $entranceFee, $monthlyFee, $discountNote) {
                    $waveRegistrationFee = isset($wave['registration_fee']) ? (int) $wave['registration_fee'] : (int) $registrationFee;
                    $waveEntranceFee = isset($wave['entrance_fee']) ? (int) $wave['entrance_fee'] : (int) $entranceFee;
                    $waveMonthlyFee = isset($wave['monthly_fee']) ? (int) $wave['monthly_fee'] : (int) $monthlyFee;
                    $waveNote = filled($wave['note'] ?? null)
                        ? (string) $wave['note']
                        : ($index === 0 ? (string) $discountNote : 'Biaya normal');

                    return [
                        'label' => filled($wave['label'] ?? null) ? (string) $wave['label'] : 'Gelombang ' . ($index + 1),
                        'range_label' => $formatWaveRange($wave['start_date'] ?? null, $wave['end_date'] ?? null, $index),
                        'note' => $waveNote,
                        'registration_fee' => $waveRegistrationFee,
                        'registration_fee_formatted' => 'Rp ' . number_format($waveRegistrationFee, 0, ',', '.'),
                        'entrance_fee' => $waveEntranceFee,
                        'entrance_fee_formatted' => 'Rp ' . number_format($waveEntranceFee, 0, ',', '.'),
                        'monthly_fee' => $waveMonthlyFee,
                        'monthly_fee_formatted' => 'Rp ' . number_format($waveMonthlyFee, 0, ',', '.'),
                    ];
                })
                ->values()
                ->all();
        }

        if (count($waveData) === 0) {
            $waveData = [
                [
                    'label' => 'Gelombang 1',
                    'range_label' => $fallbackRangeByIndex(0),
                    'note' => $discountNote,
                    'registration_fee' => (int) $registrationFee,
                    'registration_fee_formatted' => 'Rp ' . number_format((int) $registrationFee, 0, ',', '.'),
                    'entrance_fee' => (int) $entranceFee,
                    'entrance_fee_formatted' => 'Rp ' . number_format((int) $entranceFee, 0, ',', '.'),
                    'monthly_fee' => (int) $monthlyFee,
                    'monthly_fee_formatted' => 'Rp ' . number_format((int) $monthlyFee, 0, ',', '.'),
                ],
                [
                    'label' => 'Gelombang 2',
                    'range_label' => $fallbackRangeByIndex(1),
                    'note' => 'Biaya normal',
                    'registration_fee' => (int) $registrationFee,
                    'registration_fee_formatted' => 'Rp ' . number_format((int) $registrationFee, 0, ',', '.'),
                    'entrance_fee' => (int) $entranceFee,
                    'entrance_fee_formatted' => 'Rp ' . number_format((int) $entranceFee, 0, ',', '.'),
                    'monthly_fee' => (int) $monthlyFee,
                    'monthly_fee_formatted' => 'Rp ' . number_format((int) $monthlyFee, 0, ',', '.'),
                ],
                [
                    'label' => 'Gelombang 3',
                    'range_label' => $fallbackRangeByIndex(2),
                    'note' => 'Jika kuota masih tersedia',
                    'registration_fee' => (int) $registrationFee,
                    'registration_fee_formatted' => 'Rp ' . number_format((int) $registrationFee, 0, ',', '.'),
                    'entrance_fee' => (int) $entranceFee,
                    'entrance_fee_formatted' => 'Rp ' . number_format((int) $entranceFee, 0, ',', '.'),
                    'monthly_fee' => (int) $monthlyFee,
                    'monthly_fee_formatted' => 'Rp ' . number_format((int) $monthlyFee, 0, ',', '.'),
                ],
            ];
        }
    @endphp

    <section class="relative pt-16 pb-12 md:pt-20 md:pb-16 overflow-hidden bg-white">
        <div class="absolute inset-0 z-0 opacity-10 pointer-events-none">
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-[500px] h-[500px] rounded-full bg-[#1f8f55] blur-3xl"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[400px] h-[400px] rounded-full bg-[#1f8f55] blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div class="space-y-7">
                    {{-- DUMMY-CONTENT: Copy hero SPMB (termasuk tahun ajaran) masih statis sementara. --}}
                    <div class="inline-flex items-center gap-2 bg-[#1f8f55]/10 border border-[#1f8f55]/20 text-[#166b3f] px-4 py-1.5 rounded-full font-semibold text-sm">
                        <span class="w-2 h-2 rounded-full bg-[#1f8f55] animate-pulse"></span>
                        Pendaftaran Dibuka
                    </div>
                    <h1 class="text-4xl lg:text-6xl font-black tracking-tight text-[#163227] dark:text-white leading-[1.1]">
                        Pendaftaran Siswa Baru <span class="text-[#1f8f55]">{{ $feeAcademicYear }}</span>
                    </h1>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-xl leading-relaxed">
                        Mari bergabung dengan keluarga besar {{ $schoolName }}. Membangun generasi cerdas, kreatif, dan berkarakter sejak dini.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 pt-2">
                        <a href="{{ route('pendaftaran') }}"
                            class="flex items-center justify-center gap-2 bg-[#1f8f55] hover:bg-[#166b3f] text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all shadow-xl shadow-[#1f8f55]/30 transform hover:-translate-y-1">
                            <span class="material-symbols-outlined">how_to_reg</span>
                            Isi Formulir Pendaftaran
                        </a>
                        <a href="{{ route('spmb.brochure.download') }}"
                            class="flex items-center justify-center gap-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 hover:border-[#1f8f55]/50 text-gray-700 dark:text-gray-200 px-8 py-4 rounded-xl font-medium transition-all hover:bg-gray-50 dark:hover:bg-gray-700">
                            <span class="material-symbols-outlined text-[#1f8f55]">download</span>
                            Download Brosur
                        </a>
                    </div>

                    <div class="flex items-center gap-4 pt-2 text-sm text-gray-500 dark:text-gray-400">
                        {{-- DUMMY-CONTENT: Social proof avatar orang tua masih menggunakan gambar placeholder. --}}
                        <div class="flex -space-x-3">
                            <img alt="Orang tua 1" class="w-10 h-10 rounded-full border-2 border-white dark:border-background-dark object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAapM0XDCipLJI_WWUbnusP4oLNH_l7917A-AbBE5u3G-mbqrEFHl0zQtJr8gPQhhzatPrrtNIdPYYl7xMZ69Qz_0PXGdhnvwAY7asqY90C6mx_ERy34aIRRUq5TrBSMj33Y12oY983sPR7oOhckTvYyH8f4K_4lZ4wRURZfBrcBN9NJTeSR26Enh-GY1t6pXVFbvnif1n_j5QRMSOG_5dcGCCNcW0TxzdBG2999OYb7tDLP34CidGY8pE-ACuMJA3AQeRN6a4KVfg" />
                            <img alt="Orang tua 2" class="w-10 h-10 rounded-full border-2 border-white dark:border-background-dark object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC0FXi_mUQ9haai81EeZEp3mtrgVL5eQEyyro3CNw0nyvaKOyx5SktHHSSNDjXeg_d6waq8k5nYPnnNMRmBELtgvuYEeT3D_xAzW_xW1jTsmlnoV3Cb3DLd9CI-dCtsuwuY0Ag6bR9OCjOvonwAbQmc5AZnGhR9xNwesA-82ga2hGhTlr4H-dASboCP9c9yUy_9H2ttoAMy4PxlyJSB8eZ2U03xPf6fy-G-n7cr0BXgi_5GngYLcfo4XACR__g0eTw2JmQ2hwC5ZQs" />
                            <img alt="Orang tua 3" class="w-10 h-10 rounded-full border-2 border-white dark:border-background-dark object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC14mEoz01CMyUCFq_7cj7W4hPOliawWYU6iJH66t5qkys8A_JRpwmH1eVcRe8TgqRcSNAXPuHXWMCRciPSCHd8gqHUzSZRpXoq88k1VuKWAEm1kTOvjw5KrASRAfK3xlZT9Bwn8wyaXQ3dE5XWQK9XpkkgYT0nGVzth0Jz_FUOF74bW2kMr93pFQmKi5YEtmYUNTVO1199LrT4wIF62Ph0-dKb0TWuZtWIK56tylsudHgcahhtKNLNIAosbNrbrl36CNZJREZGBHA" />
                            <div class="w-10 h-10 rounded-full border-2 border-white dark:border-background-dark bg-gray-100 dark:bg-gray-800 flex items-center justify-center font-bold text-xs text-[#1f8f55]">+200</div>
                        </div>
                        <p>Orang tua telah mempercayakan anak mereka</p>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -inset-4 bg-[#1f8f55]/18 rounded-2xl rotate-3 blur-sm"></div>
                    <img alt="Anak-anak TK" class="relative rounded-2xl shadow-2xl w-full object-cover h-[340px] sm:h-[420px] lg:h-[500px] border-4 border-white dark:border-gray-800"
                        src="{{ asset('storage/images/ppb.jpeg') }}" />
                    <div class="absolute -bottom-6 -left-6 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 flex items-center gap-3">
                        <div class="bg-[#e8f7ef] dark:bg-[#1f8f55]/20 p-2 rounded-lg text-[#1f8f55]">
                            <span class="material-symbols-outlined">verified</span>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 dark:text-white">Terakreditasi A</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Pendidikan Berkualitas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-[#f8faf7] dark:bg-background-dark border-y border-[#e5eee7] dark:border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Alur Pendaftaran Mudah</h2>
                <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Proses penerimaan siswa baru dirancang agar transparan dan mudah diikuti.</p>
            </div>

            {{-- DUMMY-CONTENT: Tahapan alur SPMB masih statis. --}}
            <div class="relative">
                <div class="hidden md:block absolute top-8 left-0 w-full h-1 bg-[#d8e9db] dark:bg-gray-800 -z-0"></div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="relative group">
                        <div class="w-16 h-16 mx-auto bg-[#1f8f55] text-white rounded-full flex items-center justify-center text-2xl font-bold border-4 border-white dark:border-background-dark shadow-lg relative z-10">1</div>
                        <div class="mt-5 text-center">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Isi Formulir</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Lengkapi formulir pendaftaran secara online.</p>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="w-16 h-16 mx-auto bg-white dark:bg-gray-800 text-[#1f8f55] border-2 border-[#1f8f55] rounded-full flex items-center justify-center text-2xl font-bold relative z-10 shadow-md">2</div>
                        <div class="mt-5 text-center">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Verifikasi Data</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Admin memeriksa kelengkapan data dan berkas.</p>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="w-16 h-16 mx-auto bg-[#eef4ff] dark:bg-gray-800 text-[#4f79d6] border-2 border-[#bdd0ff] dark:border-gray-700 rounded-full flex items-center justify-center text-2xl font-bold relative z-10">3</div>
                        <div class="mt-5 text-center">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Pembayaran</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Lakukan pembayaran biaya administrasi awal.</p>
                        </div>
                    </div>
                    <div class="relative group">
                        <div class="w-16 h-16 mx-auto bg-[#e8f7ef] dark:bg-gray-800 text-[#1f8f55] border-2 border-[#94d4ac] dark:border-gray-700 rounded-full flex items-center justify-center text-2xl font-bold relative z-10">4</div>
                        <div class="mt-5 text-center">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Diterima</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Ananda resmi menjadi bagian keluarga sekolah.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div x-data="spmbWavePricing(@js($waveData))">
    <section class="py-16 bg-[#f8faf7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-12 gap-10">
                <div class="lg:col-span-7 space-y-8">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Persyaratan Dokumen</h2>
                        <p class="text-gray-600 dark:text-gray-400">Mohon siapkan dokumen digital (scan/foto) berikut sebelum mengisi formulir.</p>
                    </div>

                    {{-- DUMMY-CONTENT: Daftar persyaratan dokumen berikut masih hardcoded. --}}
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4 p-5 bg-white dark:bg-gray-800/50 rounded-xl border border-[#e6eee8] dark:border-gray-700/50">
                            <div class="w-10 h-10 rounded-lg bg-[#e8f7ef] dark:bg-[#1f8f55]/20 text-[#1f8f55] dark:text-[#89d9a8] flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-xl">child_care</span></div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white">Akta Kelahiran</h4>
                                <p class="text-xs text-gray-500 mt-1">Scan asli berwarna</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-white dark:bg-gray-800/50 rounded-xl border border-[#e6eee8] dark:border-gray-700/50">
                            <div class="w-10 h-10 rounded-lg bg-[#eef4ff] dark:bg-[#34538a]/30 text-[#4f79d6] dark:text-[#8db3ff] flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-xl">family_restroom</span></div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white">Kartu Keluarga</h4>
                                <p class="text-xs text-gray-500 mt-1">Terbaru</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-white dark:bg-gray-800/50 rounded-xl border border-[#e6eee8] dark:border-gray-700/50">
                            <div class="w-10 h-10 rounded-lg bg-[#fff3e8] dark:bg-[#8a5f2f]/30 text-[#d99832] dark:text-[#ffc56f] flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-xl">badge</span></div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white">KTP Orang Tua</h4>
                                <p class="text-xs text-gray-500 mt-1">Ayah & Ibu (dalam 1 file)</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 p-5 bg-white dark:bg-gray-800/50 rounded-xl border border-[#e6eee8] dark:border-gray-700/50">
                            <div class="w-10 h-10 rounded-lg bg-[#ffeaf1] dark:bg-[#8a3457]/30 text-[#d95788] dark:text-[#ff9ec1] flex items-center justify-center shrink-0"><span class="material-symbols-outlined text-xl">photo_camera</span></div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-white">Pas Foto</h4>
                                <p class="text-xs text-gray-500 mt-1">Ukuran 3x4 (Latar merah/biru)</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#1f8f55]/5 dark:bg-[#1f8f55]/10 border border-[#1f8f55]/20 rounded-xl p-6 flex gap-4">
                        <span class="material-symbols-outlined text-[#1f8f55] mt-1">info</span>
                        <div>
                            <h4 class="font-bold text-[#1f8f55] dark:text-white mb-1">Butuh Bantuan?</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-300">Jika Anda mengalami kesulitan upload dokumen, hubungi admin via WhatsApp di
                                <a class="inline-flex items-center gap-1 font-semibold text-[#1f8f55] underline" target="_blank" rel="noopener noreferrer" href="https://wa.me/{{ $whatsappHref }}"><i class="fa-brands fa-whatsapp text-[14px]"></i>{{ $whatsappRaw }}</a>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-[#dceade] dark:border-gray-700 overflow-hidden sticky top-28">
                        <div class="bg-[#1f8f55] p-6 text-center">
                            <h3 class="text-white text-xl font-bold">Biaya Pendidikan</h3>
                            <p class="text-white/80 text-sm mt-1"
                                x-text="selectedWave ? (selectedWave.label + ' - ' + selectedWave.range_label) : 'Tahun Ajaran {{ $feeAcademicYear }}'">
                                Tahun Ajaran {{ $feeAcademicYear }}
                            </p>
                        </div>
                        <div class="p-8 space-y-6">
                            <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 font-medium">Uang Pendaftaran</span>
                                <span class="font-bold text-gray-900 dark:text-white text-lg"
                                    x-text="selectedWave ? selectedWave.registration_fee_formatted : 'Rp {{ number_format((int) $registrationFee, 0, ',', '.') }}'">
                                    Rp {{ number_format((int) $registrationFee, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 font-medium">Uang Pangkal</span>
                                <span class="font-bold text-gray-900 dark:text-white text-lg"
                                    x-text="selectedWave ? selectedWave.entrance_fee_formatted : 'Rp {{ number_format((int) $entranceFee, 0, ',', '.') }}'">
                                    Rp {{ number_format((int) $entranceFee, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center pb-4 border-b border-gray-100 dark:border-gray-700">
                                <span class="text-gray-600 dark:text-gray-400 font-medium">SPP Bulanan</span>
                                <span class="font-bold text-gray-900 dark:text-white text-lg"
                                    x-text="selectedWave ? selectedWave.monthly_fee_formatted : 'Rp {{ number_format((int) $monthlyFee, 0, ',', '.') }}'">
                                    Rp {{ number_format((int) $monthlyFee, 0, ',', '.') }}
                                </span>
                            </div>
                            <div class="bg-[#e8f7ef] dark:bg-[#1f8f55]/20 p-4 rounded-lg"
                                x-show="selectedWave && selectedWave.note"
                                x-cloak>
                                <p class="text-sm text-[#166b3f] dark:text-[#9de0b7] text-center"
                                    x-text="selectedWave ? selectedWave.note : ''"></p>
                            </div>
                            <a href="{{ route('pendaftaran') }}" class="w-full bg-[#1f8f55] hover:bg-[#166b3f] text-white font-bold py-4 rounded-xl transition-all shadow-lg shadow-[#1f8f55]/20 flex items-center justify-center gap-2 group">
                                Daftar Sekarang
                                <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                            @if (filled($installmentNote))
                                <p class="text-xs text-center text-gray-400">{{ $installmentNote }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-[#f8faf7] dark:bg-gray-800/50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-10">Jadwal Pendaftaran</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <template x-for="(wave, waveIndex) in waves" :key="`wave-${waveIndex}`">
                    <button type="button"
                        @click="selectWave(waveIndex)"
                        class="p-6 bg-white dark:bg-background-dark rounded-xl border text-left transition-all"
                        :class="selectedWaveIndex === waveIndex
                            ? 'border-[#1f8f55] shadow-lg shadow-[#1f8f55]/20'
                            : 'border-gray-200 dark:border-gray-700 opacity-80 hover:opacity-100'">
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full mb-3"
                            :class="selectedWaveIndex === waveIndex
                                ? 'bg-[#1f8f55]/10 text-[#1f8f55]'
                                : 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-300'"
                            x-text="wave.label"></span>
                        <h3 class="font-bold text-gray-900 dark:text-white text-lg" x-text="wave.range_label"></h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2" x-text="wave.note || '-'"></p>
                    </button>
                </template>
            </div>
        </div>
    </section>
    </div>

    <script>
        function spmbWavePricing(waves) {
            const normalized = Array.isArray(waves) && waves.length > 0 ? waves : [];

            return {
                waves: normalized,
                selectedWaveIndex: 0,
                get selectedWave() {
                    return this.waves[this.selectedWaveIndex] ?? null;
                },
                selectWave(index) {
                    if (index < 0 || index >= this.waves.length) {
                        return;
                    }

                    this.selectedWaveIndex = index;
                },
            };
        }
    </script>

    @if ($faqs->isNotEmpty())
        <section class="py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6 text-center">Pertanyaan Umum SPMB</h2>
                <div class="space-y-3">
                    @foreach ($faqs as $faq)
                        <details class="group border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden bg-white dark:bg-gray-800">
                            <summary class="list-none cursor-pointer px-4 py-3 font-semibold text-gray-900 dark:text-white flex items-center justify-between">
                                <span>{{ $faq->question }}</span>
                                <span class="material-symbols-outlined text-[18px] transition-transform group-open:rotate-180">expand_more</span>
                            </summary>
                            <div class="px-4 pb-4 text-sm text-gray-600 dark:text-gray-300">
                                {!! \App\Support\CmsContent::toSafeHtml($faq->answer) !!}
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="pb-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 md:p-8 grid md:grid-cols-3 gap-6 text-sm">
                <div class="md:col-span-2">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Kontak SPMB</h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-3">{{ $schoolName }} siap membantu pertanyaan terkait pendaftaran.</p>
                    <p class="text-gray-600 dark:text-gray-300 flex items-center gap-2"><span class="material-symbols-outlined text-[18px] text-[#1f8f55]">location_on</span>{{ $address }}</p>
                </div>
                <div class="space-y-2">
                    <a href="tel:{{ $phoneHref }}" class="flex items-center gap-2 text-gray-700 dark:text-gray-200 hover:text-[#1f8f55] transition-colors"><span class="material-symbols-outlined text-[18px]">call</span>{{ $phoneRaw }}</a>
                    <a href="mailto:{{ $email }}" class="flex items-center gap-2 text-gray-700 dark:text-gray-200 hover:text-[#1f8f55] transition-colors break-all"><span class="material-symbols-outlined text-[18px]">mail</span>{{ $email }}</a>
                    <a href="https://wa.me/{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#1f8f55] text-white px-4 py-2 mt-2 hover:bg-[#166b3f] transition-colors"><i class="fa-brands fa-whatsapp text-[18px]"></i>WhatsApp Admin</a>
                </div>
            </div>
        </div>
    </section>
@endsection
