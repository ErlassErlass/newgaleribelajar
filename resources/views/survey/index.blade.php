@extends('layouts.app')

@section('title', 'Survey Kepuasan Pelanggan — Erlass Academy')
@section('description', 'Formulir Survey Kepuasan Pelanggan Program Ekstrakurikuler PT Erlass Prokreatif Indonesia.')

@section('content')
@php $sv = $survey ?? \App\Models\PublicSurvey::surveyConfig(); @endphp
<div class="bg-gradient-to-br from-[#023047] via-[#034060] to-[#0a4d6e] text-white py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 text-center">
        @if(filled($sv['header']['badge'] ?? null))
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#ffb703] text-xs font-semibold uppercase tracking-wider mb-3">
            {{ $sv['header']['badge'] }}
        </span>
        @endif
        <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight mb-3">{{ $sv['header']['title'] ?? 'Survey Kepuasan Pelanggan' }}</h1>
        <p class="text-slate-200 text-sm md:text-base max-w-2xl mx-auto">
            {{ $sv['header']['subtitle'] ?? '' }}
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 md:py-12 -mt-6">
    @if(session('survey_success'))
        <div class="bg-white border border-emerald-200 rounded-2xl shadow-lg p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h2 class="text-xl font-bold text-[#023047] mb-2">Survey Berhasil Dikirim</h2>
            <p class="text-slate-600 text-sm mb-6">{{ session('survey_success') }}</p>
            <a href="{{ route('survey.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#023047] text-white text-sm font-semibold hover:bg-[#034060] transition">
                Isi Survey Lainnya
            </a>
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
            </div>

            <!-- A. IDENTITAS RESPONDEN -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
                <h2 class="text-lg font-bold text-[#023047] pb-3 mb-5 border-b border-slate-100">
                    A. Identitas Responden
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-[#023047] mb-1">Nama Sekolah / Instansi <span class="text-red-500">*</span></label>
                        <input type="text" name="school_name" value="{{ old('school_name') }}" required placeholder="Contoh: SDIT Al-Azhar / SMPN 1 Jakarta"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">Nama Lengkap (Opsional)</label>
                        <input type="text" name="respondent_name" value="{{ old('respondent_name') }}" placeholder="Contoh: Ibu Siti / Pak Budi"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">No. WhatsApp (Opsional)</label>
                        <input type="text" name="respondent_phone" value="{{ old('respondent_phone') }}" placeholder="08xxxxxxxxxx"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">1. Jabatan <span class="text-red-500">*</span></label>
                        <select name="jabatan" required onchange="document.getElementById('jabOther').classList.toggle('hidden', this.value !== 'Lainnya')"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach(($sv['identity']['jabatan_options'] ?? ['Kepala Sekolah', 'PIC Ekskul', 'Wakil Kepala Sekolah', 'Lainnya']) as $jab)
                                <option value="{{ $jab }}" {{ old('jabatan') === $jab ? 'selected' : '' }}>{{ $jab }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="jabOther" name="jabatan_other" value="{{ old('jabatan_other') }}" placeholder="Sebutkan jabatan..."
                            class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm {{ old('jabatan') === 'Lainnya' ? '' : 'hidden' }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">2. Program Ekstrakurikuler <span class="text-red-500">*</span></label>
                        <select name="program" required onchange="document.getElementById('progOther').classList.toggle('hidden', this.value !== 'Lainnya')"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm bg-white focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">
                            <option value="">-- Pilih Program --</option>
                            @foreach(($sv['identity']['program_options'] ?? ['Coding', 'Robotik', 'Bahasa Inggris', 'Lainnya']) as $prog)
                                <option value="{{ $prog }}" {{ old('program') === $prog ? 'selected' : '' }}>{{ $prog }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="progOther" name="program_other" value="{{ old('program_other') }}" placeholder="Sebutkan nama program..."
                            class="mt-2 w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm {{ old('program') === 'Lainnya' ? '' : 'hidden' }}">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-[#023047] mb-2">3. Lama Kerja Sama <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5">
                            @foreach(($sv['identity']['lama_kerjasama_options'] ?? ['Kurang dari 3 bulan', '3–6 bulan', '6–12 bulan', 'Lebih dari 1 tahun']) as $lama)
                                <label class="cursor-pointer">
                                    <input type="radio" name="lama_kerjasama" value="{{ $lama }}" class="peer sr-only" {{ old('lama_kerjasama') === $lama ? 'checked' : '' }} required>
                                    <div class="rounded-xl border border-slate-300 bg-slate-50 px-3 py-2.5 text-center text-xs md:text-sm font-medium text-slate-700 peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition">
                                        {{ $lama }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- B. PENILAIAN KEPUASAN PELANGGAN -->
            @php
                $scaleLabels = [
                    1 => 'Tidak Puas',
                    2 => 'Kurang Puas',
                    3 => 'Cukup Puas',
                    4 => 'Puas',
                    5 => 'Sangat Puas',
                ];
            @endphp

            <div class="bg-blue-50/70 border border-blue-200 rounded-2xl p-4 text-xs md:text-sm text-[#023047]">
                <strong>B. Penilaian Kepuasan Pelanggan</strong> — Pilih skala <strong>1 (Tidak Puas)</strong> hingga <strong>5 (Sangat Puas)</strong> untuk setiap pernyataan di bawah ini.
            </div>

            @foreach($sections as $sec)
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
                    <h2 class="text-lg font-bold text-[#023047]">{{ $sec['title'] }}</h2>
                    <p class="text-xs text-slate-500 pb-3 mb-5 border-b border-slate-100">{{ $sec['subtitle'] }}</p>

                    <div class="space-y-6">
                        @foreach($sec['items'] as $idx => $stmt)
                            @php $fieldKey = "{$sec['key']}_{$idx}"; @endphp
                            <div>
                                <p class="text-sm font-semibold text-[#023047] mb-2.5">
                                    {{ $idx + 1 }}. {{ $stmt }} <span class="text-red-500">*</span>
                                </p>
                                <div class="grid grid-cols-5 gap-2">
                                    @foreach($scaleLabels as $val => $lbl)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="scores[{{ $fieldKey }}]" value="{{ $val }}" class="peer sr-only" {{ old("scores.{$fieldKey}") == $val ? 'checked' : '' }} required>
                                            <div class="rounded-xl border border-slate-200 bg-slate-50 hover:border-[#219ebc] hover:bg-sky-50 px-1 py-2.5 text-center peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition h-full flex flex-col items-center justify-center">
                                                <span class="text-base font-extrabold leading-none">{{ $val }}</span>
                                                <span class="text-[10px] md:text-[11px] leading-tight mt-1 opacity-90">{{ $lbl }}</span>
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
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 md:p-8">
                <h2 class="text-lg font-bold text-[#023047] pb-3 mb-5 border-b border-slate-100">
                    C. Evaluasi dan Masukan
                </h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">{{ $sv['evaluation']['apresiasi_label'] ?? '1. Apa hal yang paling Bapak/Ibu apresiasi dari penyelenggaraan program ekstrakurikuler kami?' }}</label>
                        <textarea name="apresiasi" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('apresiasi') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">{{ $sv['evaluation']['kendala_label'] ?? '2. Apa kendala atau kekurangan yang selama ini Bapak/Ibu rasakan dalam pelaksanaan program?' }}</label>
                        <textarea name="kendala" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('kendala') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">{{ $sv['evaluation']['aspek_peningkatan_label'] ?? '3. Aspek pelayanan apa yang menurut Bapak/Ibu paling perlu kami tingkatkan?' }}</label>
                        <textarea name="aspek_peningkatan" rows="2" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('aspek_peningkatan') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-2">{{ $sv['evaluation']['kesediaan_lanjut_label'] ?? '4. Apakah Bapak/Ibu bersedia melanjutkan kerja sama program ekstrakurikuler untuk periode berikutnya?' }} <span class="text-red-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach(($sv['evaluation']['kesediaan_lanjut_options'] ?? ['Ya', 'Ya, dengan beberapa perbaikan', 'Masih mempertimbangkan', 'Tidak']) as $opt)
                                <label class="cursor-pointer">
                                    <input type="radio" name="kesediaan_lanjut" value="{{ $opt }}" class="peer sr-only" {{ old('kesediaan_lanjut') === $opt ? 'checked' : '' }} required>
                                    <div class="rounded-xl border border-slate-300 bg-slate-50 px-3.5 py-2.5 text-sm font-medium text-slate-700 peer-checked:bg-[#023047] peer-checked:text-white peer-checked:border-[#023047] transition">
                                        {{ $opt }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-[#023047] mb-1">{{ $sv['evaluation']['saran_harapan_label'] ?? '5. Apa saran atau harapan Bapak/Ibu untuk pengembangan program ke depannya?' }}</label>
                        <textarea name="saran_harapan" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#219ebc] focus:ring-2 focus:ring-[#219ebc]/20 outline-none">{{ old('saran_harapan') }}</textarea>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-[#ffb703] hover:bg-[#fb8500] text-[#023047] font-extrabold text-base shadow-md transition">
                Kirim Survey Kepuasan
            </button>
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

                form.addEventListener('input', updateProgress);
                form.addEventListener('change', updateProgress);
                updateProgress();
            });
        </script>
    @endif
</div>
@endsection
