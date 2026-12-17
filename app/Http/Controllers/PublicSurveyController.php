<?php

namespace App\Http\Controllers;

use App\Models\PublicSurvey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicSurveyController extends Controller
{
    public function index()
    {
        $survey = PublicSurvey::surveyConfig();
        $sections = PublicSurvey::likertSections();
        return view('survey.index', compact('survey', 'sections'));
    }

    public function store(Request $request)
    {
        $sections = PublicSurvey::likertSections();

        $rules = [
            'school_name' => 'required|string|max:200',
            'respondent_name' => 'nullable|string|max:150',
            'respondent_phone' => 'nullable|string|max:30',
            'jabatan' => 'required|string|max:150',
            'jabatan_other' => 'nullable|string|max:150',
            'program' => 'required|string|max:100',
            'program_other' => 'nullable|string|max:100',
            'lama_kerjasama' => 'required|string|max:100',
            'scores' => 'required|array',
            'apresiasi' => 'nullable|string|max:2000',
            'kendala' => 'nullable|string|max:2000',
            'aspek_peningkatan' => 'nullable|string|max:2000',
            'kesediaan_lanjut' => 'required|string|max:100',
            'saran_harapan' => 'nullable|string|max:2000',
        ];

        foreach ($sections as $sec) {
            foreach ($sec['items'] as $idx => $stmt) {
                $key = "{$sec['key']}_{$idx}";
                $rules["scores.{$key}"] = 'required|integer|min:1|max:5';
            }
        }

        $validated = $request->validate($rules, [
            'school_name.required' => 'Nama sekolah/instansi wajib diisi.',
            'jabatan.required' => 'Jabatan responden wajib dipilih.',
            'program.required' => 'Program ekstrakurikuler wajib dipilih.',
            'lama_kerjasama.required' => 'Lama kerja sama wajib dipilih.',
            'kesediaan_lanjut.required' => 'Kesediaan melanjutkan kerja sama wajib dipilih.',
            'scores.*.required' => 'Seluruh pernyataan penilaian kepuasan wajib dipilih (skala 1–5).',
        ]);

        $jabatanFinal = $validated['jabatan'] === 'Lainnya' && !empty($validated['jabatan_other'])
            ? trim($validated['jabatan_other'])
            : trim($validated['jabatan']);

        $programFinal = $validated['program'] === 'Lainnya' && !empty($validated['program_other'])
            ? trim($validated['program_other'])
            : trim($validated['program']);

        $structuredScores = [];
        $allVals = [];
        foreach ($sections as $sec) {
            foreach ($sec['items'] as $idx => $stmt) {
                $key = "{$sec['key']}_{$idx}";
                $val = (int) $validated['scores'][$key];
                $allVals[] = $val;
                $structuredScores[$key] = [
                    'kategori' => $sec['title'],
                    'pernyataan' => $stmt,
                    'skor' => $val,
                ];
            }
        }

        $avgScore = count($allVals) > 0 ? round(array_sum($allVals) / count($allVals), 2) : 0;
        $pct = round(($avgScore / 5) * 100, 2);

        DB::transaction(function () use ($validated, $jabatanFinal, $programFinal, $structuredScores, $avgScore, $pct, $request) {
            PublicSurvey::create([
                'school_name' => trim($validated['school_name']),
                'respondent_name' => !empty($validated['respondent_name']) ? trim($validated['respondent_name']) : null,
                'respondent_phone' => !empty($validated['respondent_phone']) ? trim($validated['respondent_phone']) : null,
                'jabatan' => $jabatanFinal,
                'program' => $programFinal,
                'lama_kerjasama' => trim($validated['lama_kerjasama']),
                'scores' => $structuredScores,
                'avg_score' => $avgScore,
                'satisfaction_pct' => $pct,
                'apresiasi' => !empty($validated['apresiasi']) ? trim($validated['apresiasi']) : null,
                'kendala' => !empty($validated['kendala']) ? trim($validated['kendala']) : null,
                'aspek_peningkatan' => !empty($validated['aspek_peningkatan']) ? trim($validated['aspek_peningkatan']) : null,
                'kesediaan_lanjut' => trim($validated['kesediaan_lanjut']),
                'saran_harapan' => !empty($validated['saran_harapan']) ? trim($validated['saran_harapan']) : null,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('survey.index')
            ->with('survey_success', 'Terima kasih! Penilaian dan masukan Anda sangat berharga bagi peningkatan layanan Erlass Academy.');
    }
}
