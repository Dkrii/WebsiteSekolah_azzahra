@extends('layouts.app')

@section('title', 'SPMB / Pendaftaran - ' . (($layoutProfile ?? null)?->name ?? 'Sekolah'))

@section('content')
    @php
        // DUMMY-CONTENT: Nilai fallback kontak dipakai saat profil sekolah belum terisi dari CMS.
        $phoneRaw = $profile->phone ?? '(021) 789-1234';
        $phoneHref = preg_replace('/[^0-9+]/', '', $phoneRaw);
        $whatsappRaw = $profile->whatsapp ?? config('services.school_contact.whatsapp', '6285720924343');
        $whatsappHref = preg_replace('/[^0-9]/', '', $whatsappRaw);
        $email = $profile->email ?? config('services.school_contact.email', 'azzahraislamicfoundation@gmail.com');
        $academicYearValue = old('academic_year', $activeAcademicYear ?? \App\Models\EducationFee::resolveAcademicYear());
        $serverErrors = $errors->all();

        $step1Fields = ['child_name', 'birth_place', 'birth_date', 'gender', 'address', 'academic_year', 'photo'];
        $step2Fields = ['father_name', 'mother_name', 'phone', 'father_phone', 'mother_phone', 'email', 'parent_address'];
        $step3Fields = ['agreement'];

        $initialStep = 1;
        if ($errors->hasAny($step3Fields)) {
            $initialStep = 3;
        } elseif ($errors->hasAny($step2Fields)) {
            $initialStep = 2;
        } elseif ($errors->hasAny($step1Fields)) {
            $initialStep = 1;
        }
    @endphp

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <section class="px-4 md:px-10 lg:px-16 py-8 max-w-7xl mx-auto">
        {{-- DUMMY-CONTENT: Background hero pendaftaran masih gambar placeholder statis. --}}
        <div class="rounded-2xl overflow-hidden min-h-[280px] md:min-h-[340px] flex items-center justify-center text-center p-8 bg-cover bg-center"
            style='background-image: linear-gradient(rgba(0, 0, 0, .45), rgba(0, 0, 0, .55)), url("{{ asset("storage/images/2.jpeg") }}");'>
            <div class="max-w-3xl">
                <h1 class="text-white text-4xl md:text-5xl font-black leading-tight mb-3">SPMB {{ $profile->name ?? 'Sekolah' }}</h1>
                <p class="text-white/90 text-base md:text-lg">
                    Isi formulir pendaftaran berikut untuk memulai proses penerimaan peserta didik baru.
                </p>
            </div>
        </div>
    </section>

    <section class="px-4 md:px-10 lg:px-16 py-6 max-w-7xl mx-auto">
        @if (session('success'))
            <div x-data="{ open: true }"
                x-init="setTimeout(() => open = false, 6500)"
                x-show="open"
                x-transition.opacity.duration.250ms
                x-cloak
                class="fixed inset-0 z-[80] flex items-center justify-center px-4"
                role="dialog"
                aria-modal="true"
                aria-label="Notifikasi pendaftaran berhasil">
                <button type="button"
                    class="absolute inset-0 bg-[#0f1f47]/40 backdrop-blur-sm"
                    @click="open = false"
                    aria-label="Tutup notifikasi"></button>

                <div class="relative w-full max-w-md rounded-2xl overflow-hidden bg-white border border-primary/25 shadow-[0_30px_80px_-30px_rgba(20,36,74,0.55)]">
                    <div class="h-1.5 bg-gradient-to-r from-[#ff77b7] to-[#ff9ecd]"></div>
                    <div class="p-6 md:p-7 text-center">
                        <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-primary/15 text-primary">
                            <span class="material-symbols-outlined !text-[30px]">check_circle</span>
                        </div>
                        <h2 class="text-xl font-black text-[#24324a]">Pendaftaran Berhasil</h2>
                        <p class="mt-2 text-sm leading-relaxed text-text-muted">
                            {{ session('success') }}
                        </p>
                        <div class="mt-5">
                            <button type="button"
                                @click="open = false"
                                class="inline-flex items-center justify-center rounded-full bg-primary hover:bg-primary-dark text-white font-bold px-6 py-2.5 transition-colors">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data"
                    class="registration-form-surface bg-white border border-neutral rounded-2xl p-6 md:p-8 text-[#24324a]"
                    x-data="registrationStepper(@js(['initialStep' => $initialStep, 'serverErrors' => $serverErrors]))"
                    @submit.prevent="submitForm($event)"
                    novalidate>
                    @csrf

                    @if ($errors->any())
                        <div class="mb-5 rounded-2xl border border-secondary/35 bg-secondary/10 p-4 md:p-5"
                            x-show="!popupOpen">
                            <p class="font-bold text-secondary">Mohon periksa kembali data berikut:</p>
                            <ul class="mt-2 list-disc pl-5 text-sm text-[#5a4150] space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div x-show="popupOpen"
                        x-cloak
                        x-transition.opacity.duration.250ms
                        class="fixed inset-0 z-[85] flex items-center justify-center px-4"
                        role="dialog"
                        aria-modal="true"
                        aria-label="Notifikasi validasi pendaftaran">
                        <button type="button"
                            class="absolute inset-0 bg-[#0f1f47]/45 backdrop-blur-sm"
                            @click="popupOpen = false"
                            aria-label="Tutup notifikasi"></button>

                        <div class="relative w-full max-w-md rounded-2xl overflow-hidden bg-white border border-secondary/35 shadow-[0_30px_80px_-30px_rgba(20,36,74,0.55)]">
                            <div class="h-1.5 bg-gradient-to-r from-[#ff9fc9] to-[#ffc3dc]"></div>
                            <div class="p-6 md:p-7">
                                <div class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-secondary/15 text-secondary">
                                    <span class="material-symbols-outlined !text-[30px]">error</span>
                                </div>
                                <h2 class="text-xl font-black text-[#24324a] text-center" x-text="popupTitle"></h2>
                                <ul class="mt-3 list-disc pl-5 text-sm leading-relaxed text-text-muted space-y-1">
                                    <template x-for="(msg, idx) in popupMessages" :key="idx">
                                        <li x-text="msg"></li>
                                    </template>
                                </ul>
                                <div class="mt-5 text-center">
                                    <button type="button"
                                        @click="popupOpen = false"
                                        class="inline-flex items-center justify-center rounded-full bg-secondary hover:bg-[#e35d97] text-white font-bold px-6 py-2.5 transition-colors">
                                        Tutup
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <div class="flex items-center">
                            <div class="flex-1">
                                <div class="mx-auto size-8 rounded-full text-xs font-bold flex items-center justify-center transition-colors"
                                    :class="step >= 1 ? 'bg-[#1f8f55] text-white' : 'bg-gray-200 text-gray-500'">1</div>
                                <p class="text-[11px] text-center mt-2 font-semibold"
                                    :class="step >= 1 ? 'text-[#1f8f55]' : 'text-gray-400'">Data Siswa</p>
                            </div>
                            <div class="h-1 flex-1 rounded-full transition-colors"
                                :class="step >= 2 ? 'bg-[#4f79d6]' : 'bg-gray-200'"></div>
                            <div class="flex-1">
                                <div class="mx-auto size-8 rounded-full text-xs font-bold flex items-center justify-center transition-colors"
                                    :class="step >= 2 ? 'bg-[#4f79d6] text-white' : 'bg-gray-200 text-gray-500'">2</div>
                                <p class="text-[11px] text-center mt-2 font-semibold"
                                    :class="step >= 2 ? 'text-[#4f79d6]' : 'text-gray-400'">Data Orang Tua</p>
                            </div>
                            <div class="h-1 flex-1 rounded-full transition-colors"
                                :class="step >= 3 ? 'bg-primary' : 'bg-gray-200'"></div>
                            <div class="flex-1">
                                <div class="mx-auto size-8 rounded-full text-xs font-bold flex items-center justify-center transition-colors"
                                    :class="step >= 3 ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500'">3</div>
                                <p class="text-[11px] text-center mt-2 font-semibold"
                                    :class="step >= 3 ? 'text-primary' : 'text-gray-400'">Konfirmasi</p>
                            </div>
                        </div>
                    </div>

                    <div x-show="step === 1" x-ref="step1" x-transition.opacity.duration.200ms>
                        <div class="rounded-2xl border border-neutral p-5 md:p-6 space-y-5">
                            <div>
                                <h2 class="text-2xl font-black text-navy">Data Calon Siswa</h2>
                                <p class="text-sm text-text-muted mt-1">Isi data anak dengan benar sesuai dokumen resmi.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Nama Lengkap Anak <span class="text-secondary">*</span></label>
                                    <input type="text"
                                        name="child_name"
                                        value="{{ old('child_name') }}"
                                        data-step-required="true"
                                        :required="step === 1"
                                        placeholder="Contoh: Ananda Putri Ramadhani"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" placeholder="Contoh: Jakarta"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Jenis Kelamin</label>
                                    <select name="gender" class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                                        <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Tahun Ajaran</label>
                                    <input type="text" name="academic_year" value="{{ $academicYearValue }}" placeholder="Contoh: {{ $activeAcademicYear ?? 'YYYY/YYYY' }}"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Alamat Anak</label>
                                    <textarea name="address" rows="3" placeholder="Alamat domisili lengkap calon siswa"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">{{ old('address') }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Foto Anak (opsional)</label>
                                    <input type="file" name="photo" accept="image/*"
                                        class="form-file-modern w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                    <p class="text-xs text-gray-500 mt-1">Format JPG/PNG/WEBP, maksimal 2MB.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 flex justify-between items-center">
                            <a href="{{ route('spmb.info') }}" class="text-sm font-semibold text-text-muted hover:text-primary transition-colors">Batal</a>
                            <button type="button" @click="nextStep()"
                                class="inline-flex items-center gap-2 rounded-full bg-[#1f8f55] hover:bg-[#166b3f] text-white font-bold px-6 py-2.5 shadow-lg shadow-[#1f8f55]/25 transition-colors">
                                Lanjut ke Data Orang Tua
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <div x-show="step === 2" x-ref="step2" x-transition.opacity.duration.200ms x-cloak>
                        <div class="rounded-2xl border border-neutral p-5 md:p-6 space-y-5">
                            <div>
                                <h2 class="text-2xl font-black text-navy">Data Orang Tua / Wali</h2>
                                <p class="text-sm text-text-muted mt-1">Isi data kontak aktif untuk konfirmasi hasil seleksi dan registrasi ulang.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Nama Ayah <span class="text-secondary">*</span></label>
                                    <input type="text"
                                        name="father_name"
                                        value="{{ old('father_name') }}"
                                        data-step-required="true"
                                        :required="step === 2"
                                        placeholder="Nama lengkap ayah"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Nama Ibu <span class="text-secondary">*</span></label>
                                    <input type="text"
                                        name="mother_name"
                                        value="{{ old('mother_name') }}"
                                        data-step-required="true"
                                        :required="step === 2"
                                        placeholder="Nama lengkap ibu"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Nomor Utama yang Dapat Dihubungi <span class="text-secondary">*</span></label>
                                    <input type="text"
                                        name="phone"
                                        value="{{ old('phone') }}"
                                        data-step-required="true"
                                        :required="step === 2"
                                        placeholder="Contoh: 0812xxxxxx"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                    <p class="text-xs text-text-muted mt-1">Prioritas utama untuk panggilan admin.</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Nomor Ayah (opsional)</label>
                                    <input type="text" name="father_phone" value="{{ old('father_phone') }}" placeholder="Contoh: 08xxxxxxxxxx"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold mb-1">Nomor Ibu (opsional)</label>
                                    <input type="text" name="mother_phone" value="{{ old('mother_phone') }}" placeholder="Contoh: 08xxxxxxxxxx"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Alamat Orang Tua</label>
                                    <textarea name="parent_address" rows="3" placeholder="Alamat domisili orang tua/wali"
                                        class="w-full rounded-lg border-neutral focus:border-primary focus:ring-primary">{{ old('parent_address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 flex justify-between items-center">
                            <button type="button" @click="prevStep()"
                                class="inline-flex items-center gap-2 rounded-full border border-neutral px-5 py-2.5 text-sm font-semibold text-text-dark hover:bg-gray-50 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali
                            </button>
                            <button type="button" @click="nextStep()"
                                class="inline-flex items-center gap-2 rounded-full bg-[#4f79d6] hover:bg-[#3f66bd] text-white font-bold px-6 py-2.5 shadow-lg shadow-[#4f79d6]/25 transition-colors">
                                Lanjut ke Konfirmasi
                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                            </button>
                        </div>
                    </div>

                    <div x-show="step === 3" x-ref="step3" x-transition.opacity.duration.200ms x-cloak>
                        <div class="rounded-2xl border border-neutral p-5 md:p-6 space-y-5">
                            <div>
                                <h2 class="text-2xl font-black text-navy">Konfirmasi Data</h2>
                                <p class="text-sm text-text-muted mt-1">Pastikan data yang diisi sudah benar sebelum dikirim.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="rounded-xl border border-neutral bg-background-soft p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-primary mb-2">Data Siswa</p>
                                    <ul class="text-sm text-text-muted space-y-1">
                                        <li>Nama lengkap calon siswa sudah sesuai dokumen.</li>
                                        <li>Tanggal lahir, jenis kelamin, dan alamat sudah diperiksa.</li>
                                        <li>Foto anak sudah diunggah jika diperlukan.</li>
                                    </ul>
                                </div>
                                <div class="rounded-xl border border-neutral bg-background-soft p-4">
                                    <p class="text-xs font-bold uppercase tracking-wider text-primary mb-2">Data Orang Tua</p>
                                    <ul class="text-sm text-text-muted space-y-1">
                                        <li>Nomor utama dapat dihubungi dan aktif WhatsApp.</li>
                                        <li>Nomor ayah/ibu opsional sudah diisi jika tersedia.</li>
                                        <li>Email dan alamat wali sudah sesuai.</li>
                                    </ul>
                                </div>
                            </div>

                            <label class="flex items-start gap-3 rounded-lg border border-primary/30 bg-primary/5 p-4">
                                <input type="checkbox"
                                    name="agreement"
                                    value="1"
                                    data-step-required="true"
                                    :required="step === 3"
                                    class="mt-1 rounded border-neutral text-primary focus:ring-primary">
                                <span class="text-sm text-text-muted">
                                    Saya menyatakan bahwa data yang saya isi adalah benar dan bersedia dihubungi oleh pihak sekolah untuk proses verifikasi serta registrasi.
                                </span>
                            </label>
                        </div>

                        <div class="pt-6 flex justify-between items-center">
                            <button type="button" @click="prevStep()"
                                class="inline-flex items-center gap-2 rounded-full border border-neutral px-5 py-2.5 text-sm font-semibold text-text-dark hover:bg-gray-50 transition-colors">
                                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                                Kembali
                            </button>
                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-full bg-primary hover:bg-primary-dark text-white font-bold px-8 py-3 shadow-lg shadow-primary/25 transition-colors">
                                <span class="material-symbols-outlined">send</span>
                                Kirim Pendaftaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="bg-white border border-neutral rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-navy mb-4">Informasi Kontak</h3>
                    <div class="space-y-3 text-sm text-text-muted">
                        <p class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary mt-0.5">location_on</span>
                            <span>{{ $profile->address ?? 'Alamat sekolah belum tersedia.' }}</span>
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">call</span>
                            <a href="tel:{{ $phoneHref }}" class="hover:text-primary">{{ $phoneRaw }}</a>
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px] text-primary">mail</span>
                            <a href="mailto:{{ $email }}" class="hover:text-primary break-all">{{ $email }}</a>
                        </p>
                        <p class="pt-2">
                            <a href="https://wa.me/{{ $whatsappHref }}" target="_blank" rel="noopener noreferrer"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary text-white font-semibold hover:bg-primary transition-colors">
                                <i class="fa-brands fa-whatsapp text-[18px]"></i>
                                Chat WhatsApp
                            </a>
                        </p>
                    </div>
                </div>

                @if ($faqs->isNotEmpty())
                    <div class="bg-white border border-neutral rounded-2xl p-6">
                        <h3 class="text-lg font-bold text-navy mb-4">FAQ Pendaftaran</h3>
                        <div class="space-y-3">
                            @foreach ($faqs as $faq)
                                <details class="group border border-neutral rounded-lg overflow-hidden">
                                    <summary class="list-none cursor-pointer px-4 py-3 font-semibold text-navy flex items-center justify-between">
                                        <span>{{ $faq->question }}</span>
                                        <span class="material-symbols-outlined text-[18px] transition-transform group-open:rotate-180">expand_more</span>
                                    </summary>
                                <div class="px-4 pb-3 text-sm text-text-muted">
                                        {!! \App\Support\CmsContent::toSafeHtml($faq->answer) !!}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('registrationStepper', (config = {}) => ({
                step: config.initialStep ?? 1,
                totalStep: 3,
                popupOpen: Array.isArray(config.serverErrors) && config.serverErrors.length > 0,
                popupTitle: 'Mohon periksa kembali data berikut:',
                popupMessages: Array.isArray(config.serverErrors) ? config.serverErrors : [],
                showPopup(title, messages = []) {
                    this.popupTitle = title;
                    this.popupMessages = messages;
                    this.popupOpen = true;
                },
                nextStep() {
                    if (!this.validateCurrentStep()) {
                        return;
                    }

                    this.step = Math.min(this.totalStep, this.step + 1);
                },
                prevStep() {
                    this.step = Math.max(1, this.step - 1);
                },
                submitForm(event) {
                    if (this.step !== this.totalStep) {
                        this.step = this.totalStep;
                    }

                    if (!this.validateCurrentStep()) {
                        return;
                    }

                    event.target.submit();
                },
                validateCurrentStep() {
                    const panel = this.$refs[`step${this.step}`];
                    if (!panel) {
                        return true;
                    }

                    const requiredFields = panel.querySelectorAll('[data-step-required="true"]');

                    for (const field of requiredFields) {
                        if (field.type === 'checkbox') {
                            if (!field.checked) {
                                field.setCustomValidity('Mohon centang persetujuan sebelum kirim pendaftaran.');
                                this.showPopup('Konfirmasi belum lengkap', ['Silakan centang persetujuan data sebelum kirim pendaftaran.']);
                                field.focus();
                                return false;
                            }
                            field.setCustomValidity('');
                            continue;
                        }

                        const value = (field.value || '').toString().trim();
                        if (value === '') {
                            const labelText = field.closest('div')?.querySelector('label')?.textContent?.replace('*', '').trim() || 'Kolom wajib';
                            field.setCustomValidity('Kolom ini wajib diisi.');
                            this.showPopup('Data belum lengkap', [`${labelText} masih kosong.`]);
                            field.focus();
                            return false;
                        }

                        field.setCustomValidity('');
                    }

                    return true;
                },
            }));
        });
    </script>
@endsection
