@extends('layouts.app')

@section('title', 'Survey Kepuasan Pelanggan — Erlass Academy')
@section('description', 'Formulir Survey Kepuasan Pelanggan Program Ekstrakurikuler PT Erlass Prokreatif Indonesia.')

@section('content')
@php $sv = $survey ?? \App\Models\PublicSurvey::surveyConfig(); @endphp
<div class="relative overflow-hidden bg-[#023047] bg-cover bg-center text-white py-12 md:py-16" style="background-image: url('{{ asset('img/survey-banner.jpg') }}');">
    <div class="absolute inset-0 bg-gradient-to-r from-[#023047]/65 via-[#023047]/45 to-[#023047]/20 pointer-events-none" aria-hidden="true"></div>
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 text-center">
        @if(filled($sv['header']['badge'] ?? null))
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-[#ffb703] text-xs font-semibold uppercase tracking-wider mb-3">
            {{ $sv['header']['badge'] }}
        </span>
        @endif
        <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight mb-3 drop-shadow-sm">{{ $sv['header']['title'] ?? 'Survey Kepuasan Pelanggan' }}</h1>
        <p class="text-slate-100 text-sm md:text-base max-w-2xl mx-auto drop-shadow-xs">
            {{ $sv['header']['subtitle'] ?? '' }}
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 md:py-12 -mt-6">
    @if(session('survey_success'))
        <!-- Popup Thanks Card Modal -->
        <div id="survey-thanks-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#023047]/75 backdrop-blur-sm overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="thanks-heading">
            <div class="relative w-full max-w-lg bg-white rounded-3xl border-2 border-[#219ebc] shadow-2xl pt-12 pb-8 px-6 sm:px-9 text-center my-10 animate-[fadeIn_0.25s_ease-out]">
                <!-- Close Button -->
                <button type="button" onclick="document.getElementById('survey-thanks-modal').classList.add('hidden')" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-[#023047] flex items-center justify-center transition" aria-label="Tutup popup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <!-- Overlapping Top Checkmark Badge with Burst Rays -->
                <div class="absolute -top-10 left-1/2 -translate-x-1/2 flex items-center justify-center">
                    <div class="relative flex items-center justify-center">
                        <!-- Left burst rays -->
                        <svg class="w-8 h-8 text-emerald-500 -mr-1" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M22 8L12 4M20 16H8M22 24L12 28" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                        <!-- Main green circle -->
                        <div class="w-20 h-20 rounded-full bg-white p-1.5 shadow-lg ring-1 ring-emerald-200 flex items-center justify-center">
                            <div class="w-full h-full rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white shadow-inner">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <!-- Right burst rays -->
                        <svg class="w-8 h-8 text-emerald-500 -ml-1" viewBox="0 0 32 32" fill="none" aria-hidden="true">
                            <path d="M10 8L20 4M12 16H24M10 24L20 28" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>

                <!-- Heading + Curved Orange Accent -->
                <h2 id="thanks-heading" class="text-3xl sm:text-4xl font-extrabold text-[#023047] tracking-tight">
                    Terima Kasih!
                </h2>
                <svg class="w-56 h-3 mx-auto mt-1 text-[#fb8500]" viewBox="0 0 220 12" fill="none" aria-hidden="true">
                    <path d="M4 9C65 2 155 2 216 9" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/>
                </svg>

                <h3 class="text-lg sm:text-xl font-bold text-[#023047] mt-2">
                    Survey Berhasil Dikirim
                </h3>

                <!-- Green Status Pill -->
                <div class="mt-3">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Jawaban Anda telah tersimpan
                    </span>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 mt-3 leading-relaxed">
                    {{ session('survey_success') }}
                </p>

                <!-- Sky Blue Participation Box -->
                <div class="mt-5 rounded-2xl bg-[#8ecae6]/20 border border-[#8ecae6]/60 p-4 flex items-center gap-3.5 text-left">
                    <div class="shrink-0 pr-3.5 border-r border-[#219ebc]/30 text-[#219ebc]">
                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs sm:text-sm font-bold text-[#023047]">Terima kasih atas partisipasi Anda.</p>
                        <p class="text-[11px] sm:text-xs text-slate-600 leading-relaxed mt-0.5">
                            Terima kasih telah meluangkan waktu untuk memberikan penilaian dan masukan bagi peningkatan kualitas layanan kami.
                        </p>
                    </div>
                </div>

                <!-- Tagline + Orange Swoosh -->
                <div class="mt-5">
                    <p class="text-base sm:text-lg font-extrabold italic text-[#023047]">
                        Masukan Anda, Kemajuan Kami.
                    </p>
                    <svg class="w-48 h-2.5 mx-auto mt-0.5 text-[#ffb703]" viewBox="0 0 200 10" fill="none" aria-hidden="true">
                        <path d="M4 7C60 2 140 2 196 7" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>

                <!-- Corporate Signature -->
                <div class="mt-4">
                    <p class="text-xs sm:text-sm font-bold text-[#023047]">PT. Erlass Prokreatif Indonesia</p>
                    <p class="text-[11px] text-slate-500">ERLASS | Education &amp; Innovation</p>
                </div>

                <!-- Primary & Secondary Actions -->
                <div class="mt-6 flex flex-col items-center gap-2.5">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full bg-gradient-to-r from-[#fb8500] to-[#ffb703] hover:from-[#e07600] hover:to-[#e6a500] text-white font-bold text-sm shadow-lg shadow-orange-500/25 hover:-translate-y-0.5 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Kembali ke Beranda</span>
                    </a>
                    <a href="{{ route('survey.index') }}" class="text-xs font-semibold text-[#219ebc] hover:text-[#023047] transition">
                        Isi Survey Lainnya
                    </a>
                </div>
            </div>
        </div>

        <!-- Inline fallback card if popup closed -->
        <div class="bg-white border border-emerald-200 rounded-2xl shadow-lg p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-xl font-bold text-[#023047] mb-2">Survey Berhasil Dikirim</h2>
            <p class="text-slate-600 text-sm mb-6">{{ session('survey_success') }}</p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('home') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#fb8500] to-[#ffb703] text-white text-sm font-bold shadow transition">
                    Kembali ke Beranda
                </a>
                <a href="{{ route('survey.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#023047] text-white text-sm font-semibold hover:bg-[#034060] transition">
                    Isi Survey Lainnya
                </a>
            </div>
        </div>
    @else
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-2xl p-4 mb-6 text-sm">
                <div class="font-bold mb-1">Mohon lengkapi isian berikut:</div>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="survey-form" method="POST" action="{{ route('survey.store') }}" class="space-y-6">
            @csrf

            <!-- Sticky Progress Bar -->
            <div class="sticky top-20 z-30 bg-white/95 backdrop-blur-md border border-slate-200 rounded-2xl shadow-sm px-5 py-3.5">
                <div class="flex items-center justify-between gap-4 mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#023047]">Progres Pengisian</span>
                        <span id="survey-progress-status" class="hidden sm:inline-block text-xs font-medium text-slate-500">· Mulai mengisi</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs font-bold">
                        <span id="survey-progress-count" class="text-slate-600">0 / 0 wajib</span>
                        <span id="survey-progress-pct" class="px-2 py-0.5 rounded-full bg-[#8ecae6]/25 text-[#023047]">0%</span>
                    </div>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="survey-progress-aria">
                    <div id="survey-progress-bar" class="h-full w-0 rounded-full bg-gradient-to-r from-[#219ebc] via-[#ffb703] to-[#fb8500] transition-all duration-300 ease-out"></div>
                </div>
                <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] font-medium text-slate-500">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-slate-300 border border-slate-400"></span>
                        <span>Belum dikerjakan</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[#0284c7]">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#8ecae6] border border-[#219ebc]"></span>
                        <span>Sedang dikerjakan</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-[#219ebc] font-semibold">
                        <span class="inline-flex items-center justify-center w-3.5 h-3.5 rounded-full bg-[#219ebc] text-white">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span>Selesai</span>
                    </span>
                </div>

                <!-- Stepper Navigation Pills -->
                <div id="survey-stepper" class="mt-3 pt-3 border-t border-slate-100 flex items-center gap-1.5 overflow-x-auto pb-1">
                    <button type="button" data-step-pill="0" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition border">
                        <span>A. Identitas</span>
                    </button>
                    @foreach($sections as $sIdx => $sec)
                        <button type="button" data-step-pill="{{ $sIdx + 1 }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition border" title="{{ $sec['title'] }}">
                            <span>B{{ $sIdx + 1 }}</span>
                        </button>
                    @endforeach
                    <button type="button" data-step-pill="{{ count($sections) + 1 }}" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition border">
                        <span>C. Evaluasi</span>
                    </button>
                </div>
            </div>

            <!-- Step Error Banner (client-side step validation) -->
            <div id="survey-step-error" class="hidden bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl px-4 py-3 text-xs sm:text-sm font-medium flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                <span>Mohon lengkapi seluruh pertanyaan wajib (*) pada bagian ini sebelum melanjutkan.</span>
            </div>

            <!-- STEP 0: A. IDENTITAS RESPONDEN -->
            <div data-survey-step="0" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5 md:p-6">
                <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-[#023047]">
                        A. Identitas Responden
                    </h2>
                    <span class="text-xs font-semibold text-slate-400">Bagian 1 dari {{ count($sections) + 2 }}</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div data-survey-q class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">Nama Sekolah / Instansi <span class="text-red-500">*</span></label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <input type="text" name="school_name" value="{{ old('school_name') }}" required placeholder="Contoh: SDIT Al-Azhar / SMPN 1 Jakarta"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">Nama Lengkap (Opsional)</label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <input type="text" name="respondent_name" value="{{ old('respondent_name') }}" placeholder="Contoh: Ibu Siti / Pak Budi"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">No. WhatsApp (Opsional)</label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <input type="text" name="respondent_phone" value="{{ old('respondent_phone') }}" placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">1. Jabatan <span class="text-red-500">*</span></label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <select name="jabatan" required onchange="document.getElementById('jabOther').classList.toggle('hidden', this.value !== 'Lainnya')"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach(($sv['identity']['jabatan_options'] ?? ['Kepala Sekolah', 'PIC Ekskul', 'Wakil Kepala Sekolah', 'Lainnya']) as $jab)
                                <option value="{{ $jab }}" {{ old('jabatan') === $jab ? 'selected' : '' }}>{{ $jab }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="jabOther" name="jabatan_other" value="{{ old('jabatan_other') }}" placeholder="Sebutkan jabatan..."
                            class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm {{ old('jabatan') === 'Lainnya' ? '' : 'hidden' }}">
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">2. Program Ekstrakurikuler <span class="text-red-500">*</span></label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <select name="program" required onchange="document.getElementById('progOther').classList.toggle('hidden', this.value !== 'Lainnya')"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                            <option value="">-- Pilih Program --</option>
                            @foreach(($sv['identity']['program_options'] ?? ['Coding', 'Robotik', 'Bahasa Inggris', 'Lainnya']) as $prog)
                                <option value="{{ $prog }}" {{ old('program') === $prog ? 'selected' : '' }}>{{ $prog }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="progOther" name="program_other" value="{{ old('program_other') }}" placeholder="Sebutkan nama program..."
                            class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm {{ old('program') === 'Lainnya' ? '' : 'hidden' }}">
                    </div>
                    <div data-survey-q class="md:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <label class="block text-sm font-semibold text-[#023047]">3. Lama Kerja Sama <span class="text-red-500">*</span></label>
                            <span data-q-status class="shrink-0"></span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5">
                            @foreach(($sv['identity']['lama_kerjasama_options'] ?? ['Kurang dari 3 bulan', '3–6 bulan', '6–12 bulan', 'Lebih dari 1 tahun']) as $lama)
                                <label class="cursor-pointer">
                                    <input type="radio" name="lama_kerjasama" value="{{ $lama }}" class="peer sr-only" {{ old('lama_kerjasama') === $lama ? 'checked' : '' }} required>
                                    <div class="rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-center text-xs md:text-sm font-medium text-slate-700 peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition">
                                        {{ $lama }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- B. PENILAIAN KEPUASAN PELANGGAN (1 kategori per langkah agar ringkas) -->
            @php
                $scaleLabels = [
                    1 => 'Tidak Puas',
                    2 => 'Kurang Puas',
                    3 => 'Cukup Puas',
                    4 => 'Puas',
                    5 => 'Sangat Puas',
                ];
            @endphp

            @foreach($sections as $sIdx => $sec)
                <div data-survey-step="{{ $sIdx + 1 }}" class="hidden bg-white border border-slate-200 rounded-2xl shadow-sm p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-[#8ecae6]/20 text-[#023047] text-[11px] font-bold uppercase tracking-wider">
                            B. Penilaian Kepuasan (Skala 1–5)
                        </span>
                        <span class="text-xs font-semibold text-slate-400">Bagian {{ $sIdx + 2 }} dari {{ count($sections) + 2 }}</span>
                    </div>
                    <h2 class="text-lg font-bold text-[#023047] mt-1">{{ $sec['title'] }}</h2>
                    <p class="text-xs text-slate-500 pb-3 mb-4 border-b border-slate-100">{{ $sec['subtitle'] }}</p>

                    <div class="space-y-3">
                        @foreach($sec['items'] as $idx => $stmt)
                            @php $fieldKey = "{$sec['key']}_{$idx}"; @endphp
                            <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-3.5 transition-all duration-200">
                                <div class="flex items-start justify-between gap-3 mb-2">
                                    <p class="text-sm font-semibold text-[#023047]">
                                        {{ $idx + 1 }}. {{ $stmt }} <span class="text-red-500">*</span>
                                    </p>
                                    <span data-q-status class="shrink-0 mt-0.5"></span>
                                </div>
                                <div class="grid grid-cols-5 gap-1.5 sm:gap-2">
                                    @foreach($scaleLabels as $val => $lbl)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="scores[{{ $fieldKey }}]" value="{{ $val }}" class="peer sr-only" {{ old("scores.{$fieldKey}") == $val ? 'checked' : '' }} required>
                                            <div class="rounded-xl border border-slate-200 bg-white hover:border-[#219ebc] hover:bg-sky-50 px-1 py-2 text-center peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition h-full flex flex-col items-center justify-center">
                                                <span class="text-sm sm:text-base font-extrabold leading-none">{{ $val }}</span>
                                                <span class="text-[10px] leading-tight mt-0.5 opacity-90">{{ $lbl }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <!-- C. EVALUASI DAN MASUKAN -->
            <div data-survey-step="{{ count($sections) + 1 }}" class="hidden bg-white border border-slate-200 rounded-2xl shadow-sm p-5 md:p-6">
                <div class="flex items-center justify-between gap-2 pb-3 mb-4 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-[#023047]">
                        C. Evaluasi dan Masukan
                    </h2>
                    <span class="text-xs font-semibold text-slate-400">Bagian {{ count($sections) + 2 }} dari {{ count($sections) + 2 }}</span>
                </div>
                <div class="space-y-4">
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">{{ $sv['evaluation']['apresiasi_label'] ?? '1. Apa hal yang paling Bapak/Ibu apresiasi dari penyelenggaraan program ekstrakurikuler kami?' }}</label>
                            <span data-q-status class="shrink-0 mt-0.5"></span>
                        </div>
                        <textarea name="apresiasi" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('apresiasi') }}</textarea>
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">{{ $sv['evaluation']['kendala_label'] ?? '2. Apa kendala atau kekurangan yang selama ini Bapak/Ibu rasakan dalam pelaksanaan program?' }}</label>
                            <span data-q-status class="shrink-0 mt-0.5"></span>
                        </div>
                        <textarea name="kendala" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('kendala') }}</textarea>
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">{{ $sv['evaluation']['aspek_peningkatan_label'] ?? '3. Aspek pelayanan apa yang menurut Bapak/Ibu paling perlu kami tingkatkan?' }}</label>
                            <span data-q-status class="shrink-0 mt-0.5"></span>
                        </div>
                        <textarea name="aspek_peningkatan" rows="2" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('aspek_peningkatan') }}</textarea>
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <label class="block text-sm font-semibold text-[#023047]">{{ $sv['evaluation']['kesediaan_lanjut_label'] ?? '4. Apakah Bapak/Ibu bersedia melanjutkan kerja sama program ekstrakurikuler untuk periode berikutnya?' }} <span class="text-red-500">*</span></label>
                            <span data-q-status class="shrink-0 mt-0.5"></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach(($sv['evaluation']['kesediaan_lanjut_options'] ?? ['Ya', 'Ya, dengan beberapa perbaikan', 'Masih mempertimbangkan', 'Tidak']) as $opt)
                                <label class="cursor-pointer">
                                    <input type="radio" name="kesediaan_lanjut" value="{{ $opt }}" class="peer sr-only" {{ old('kesediaan_lanjut') === $opt ? 'checked' : '' }} required>
                                    <div class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-700 peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition">
                                        {{ $opt }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div data-survey-q class="rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200">
                        <div class="flex items-start justify-between gap-3 mb-1.5">
                            <label class="block text-sm font-semibold text-[#023047]">{{ $sv['evaluation']['saran_harapan_label'] ?? '5. Apa saran atau harapan Bapak/Ibu untuk pengembangan program ke depannya?' }}</label>
                            <span data-q-status class="shrink-0 mt-0.5"></span>
                        </div>
                        <textarea name="saran_harapan" rows="3" class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('saran_harapan') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Step Navigation Controls -->
            <div class="flex items-center justify-between gap-3 pt-2">
                <button type="button" id="survey-prev-btn" class="hidden inline-flex items-center gap-2 px-5 py-3 rounded-2xl border border-slate-300 bg-white hover:bg-slate-50 text-[#023047] font-bold text-sm transition">
                    <span>← Sebelumnya</span>
                </button>
                <div class="ml-auto flex items-center gap-3">
                    <button type="button" id="survey-next-btn" class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-[#219ebc] hover:bg-[#19829d] text-white font-bold text-sm shadow-md transition">
                        <span>Lanjut Bagian Berikutnya →</span>
                    </button>
                    <button type="submit" id="survey-submit-btn" class="hidden py-3 px-7 rounded-2xl bg-gradient-to-r from-[#fb8500] to-[#ffb703] hover:from-[#e07600] hover:to-[#e6a500] text-white font-extrabold text-sm sm:text-base shadow-md transition">
                        Kirim Survey Kepuasan
                    </button>
                </div>
            </div>
        </form>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('survey-form');
                if (!form) return;

                const bar = document.getElementById('survey-progress-bar');
                const aria = document.getElementById('survey-progress-aria');
                const countEl = document.getElementById('survey-progress-count');
                const pctEl = document.getElementById('survey-progress-pct');
                const statusEl = document.getElementById('survey-progress-status');

                function updateProgress() {
                    const requiredEls = form.querySelectorAll('[required]');
                    const groups = new Map();

                    requiredEls.forEach(function (el) {
                        const name = el.getAttribute('name') || el.id;
                        if (!groups.has(name)) groups.set(name, []);
                        groups.get(name).push(el);
                    });

                    let total = groups.size;
                    let filled = 0;

                    groups.forEach(function (els) {
                        const first = els[0];
                        if (first.type === 'radio' || first.type === 'checkbox') {
                            if (els.some(function (item) { return item.checked; })) filled++;
                        } else {
                            if (first.value && first.value.trim() !== '') filled++;
                        }
                    });

                    const pct = total > 0 ? Math.round((filled / total) * 100) : 0;

                    bar.style.width = pct + '%';
                    aria.setAttribute('aria-valuenow', String(pct));
                    countEl.textContent = filled + ' / ' + total + ' wajib';
                    pctEl.textContent = pct + '%';

                    if (pct === 100) {
                        bar.className = 'h-full rounded-full bg-emerald-500 transition-all duration-300 ease-out';
                        pctEl.className = 'px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700';
                        statusEl.textContent = '· Semua isian wajib lengkap!';
                    } else if (pct > 0) {
                        bar.className = 'h-full rounded-full bg-gradient-to-r from-[#219ebc] via-[#ffb703] to-[#fb8500] transition-all duration-300 ease-out';
                        pctEl.className = 'px-2 py-0.5 rounded-full bg-[#8ecae6]/25 text-[#023047]';
                        statusEl.textContent = '· Sedang mengisi...';
                    } else {
                        bar.className = 'h-full rounded-full bg-gradient-to-r from-[#219ebc] via-[#ffb703] to-[#fb8500] transition-all duration-300 ease-out';
                        pctEl.className = 'px-2 py-0.5 rounded-full bg-[#8ecae6]/25 text-[#023047]';
                        statusEl.textContent = '· Mulai mengisi';
                    }
                }

                const steps = Array.from(form.querySelectorAll('[data-survey-step]'));
                const pills = Array.from(form.querySelectorAll('[data-step-pill]'));
                const prevBtn = document.getElementById('survey-prev-btn');
                const nextBtn = document.getElementById('survey-next-btn');
                const submitBtn = document.getElementById('survey-submit-btn');
                const stepError = document.getElementById('survey-step-error');

                let currentStep = 0;
                let activeQuestion = null;

                function isStepComplete(stepEl) {
                    const requiredEls = stepEl.querySelectorAll('[required]');
                    const groups = new Map();
                    requiredEls.forEach(function (el) {
                        const name = el.getAttribute('name') || el.id;
                        if (!groups.has(name)) groups.set(name, []);
                        groups.get(name).push(el);
                    });

                    let complete = true;
                    groups.forEach(function (els) {
                        const first = els[0];
                        if (first.type === 'radio' || first.type === 'checkbox') {
                            if (!els.some(function (i) { return i.checked; })) complete = false;
                        } else {
                            if (!first.value || first.value.trim() === '') complete = false;
                        }
                    });
                    return complete;
                }

                function updateStepperPills() {
                    pills.forEach(function (pill, idx) {
                        const stepEl = steps[idx];
                        const done = stepEl ? isStepComplete(stepEl) : false;
                        const isCurrent = idx === currentStep;

                        pill.classList.remove(
                            'bg-slate-100', 'text-slate-500', 'border-slate-200',
                            'bg-[#8ecae6]/30', 'text-[#023047]', 'border-[#219ebc]', 'ring-2', 'ring-[#219ebc]/25',
                            'bg-[#219ebc]', 'text-white', 'border-[#219ebc]'
                        );

                        const baseLabel = pill.getAttribute('data-base-label') || pill.textContent.trim();
                        pill.setAttribute('data-base-label', baseLabel);

                        if (isCurrent) {
                            pill.classList.add('bg-[#8ecae6]/30', 'text-[#023047]', 'border-[#219ebc]', 'ring-2', 'ring-[#219ebc]/25');
                            pill.innerHTML = (done
                                ? '<svg class="w-3.5 h-3.5 text-[#219ebc]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>'
                                : '<span class="w-2 h-2 rounded-full bg-[#219ebc]"></span>') + '<span>' + baseLabel + '</span>';
                        } else if (done) {
                            pill.classList.add('bg-[#219ebc]', 'text-white', 'border-[#219ebc]');
                            pill.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg><span>' + baseLabel + '</span>';
                        } else {
                            pill.classList.add('bg-slate-100', 'text-slate-500', 'border-slate-200');
                            pill.innerHTML = '<span>' + baseLabel + '</span>';
                        }
                    });
                }

                function showStep(index, shouldScroll) {
                    currentStep = Math.max(0, Math.min(index, steps.length - 1));
                    steps.forEach(function (step, idx) {
                        step.classList.toggle('hidden', idx !== currentStep);
                    });

                    prevBtn.classList.toggle('hidden', currentStep === 0);
                    nextBtn.classList.toggle('hidden', currentStep === steps.length - 1);
                    submitBtn.classList.toggle('hidden', currentStep !== steps.length - 1);
                    stepError.classList.add('hidden');

                    updateStepperPills();

                    if (shouldScroll) {
                        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }

                prevBtn.addEventListener('click', function () {
                    showStep(currentStep - 1, true);
                });

                nextBtn.addEventListener('click', function () {
                    if (!isStepComplete(steps[currentStep])) {
                        stepError.classList.remove('hidden');
                        stepError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        return;
                    }
                    showStep(currentStep + 1, true);
                });

                pills.forEach(function (pill, idx) {
                    pill.addEventListener('click', function () {
                        showStep(idx, true);
                    });
                });

                function isQuestionAnswered(box) {
                    const radios = box.querySelectorAll('input[type="radio"], input[type="checkbox"]');
                    if (radios.length > 0) {
                        return Array.from(radios).some(function (r) { return r.checked; });
                    }
                    const field = box.querySelector('input:not([type="hidden"]), select, textarea');
                    return field ? field.value.trim() !== '' : false;
                }

                function updateQuestionStates() {
                    const boxes = form.querySelectorAll('[data-survey-q]');
                    boxes.forEach(function (box) {
                        const answered = isQuestionAnswered(box);
                        const isActive = box === activeQuestion;
                        const badge = box.querySelector('[data-q-status]');

                        box.classList.remove(
                            'bg-slate-50', 'border-slate-200',
                            'bg-[#8ecae6]/30', 'border-[#219ebc]', 'ring-2', 'ring-[#219ebc]/25',
                            'bg-sky-50/50', 'border-[#8ecae6]'
                        );

                        if (isActive && !answered) {
                            // Sedang dikerjakan: biru lebih terang
                            box.classList.add('bg-[#8ecae6]/30', 'border-[#219ebc]', 'ring-2', 'ring-[#219ebc]/25');
                            if (badge) {
                                badge.innerHTML = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#219ebc]/15 text-[#0284c7] text-[11px] font-bold">Sedang diisi</span>';
                            }
                        } else if (answered) {
                            // Selesai: ditandai centang biru (jika sedang aktif juga tetap tampil highlight biru)
                            if (isActive) {
                                box.classList.add('bg-[#8ecae6]/30', 'border-[#219ebc]', 'ring-2', 'ring-[#219ebc]/25');
                            } else {
                                box.classList.add('bg-sky-50/50', 'border-[#8ecae6]');
                            }
                            if (badge) {
                                badge.innerHTML = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#219ebc] text-white text-[11px] font-bold shadow-xs">' +
                                    '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>' +
                                    '<span>Selesai</span></span>';
                            }
                        } else {
                            // Belum dikerjakan: abu-abu
                            box.classList.add('bg-slate-50', 'border-slate-200');
                            if (badge) {
                                badge.innerHTML = '<span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-200/80 text-slate-500 text-[11px] font-semibold">Belum diisi</span>';
                            }
                        }
                    });
                }

                form.addEventListener('focusin', function (e) {
                    const box = e.target.closest('[data-survey-q]');
                    if (box) {
                        activeQuestion = box;
                        updateQuestionStates();
                    }
                });

                form.addEventListener('pointerdown', function (e) {
                    const box = e.target.closest('[data-survey-q]');
                    if (box) {
                        activeQuestion = box;
                        updateQuestionStates();
                    }
                });

                form.addEventListener('input', function () {
                    updateProgress();
                    updateQuestionStates();
                    updateStepperPills();
                });
                form.addEventListener('change', function () {
                    updateProgress();
                    updateQuestionStates();
                    updateStepperPills();
                });

                updateProgress();
                updateQuestionStates();
                showStep(0, false);
            });
        </script>
    @endif
</div>
@endsection
