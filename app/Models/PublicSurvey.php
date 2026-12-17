<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicSurvey extends Model
{
    protected $fillable = [
        'school_name',
        'respondent_name',
        'respondent_phone',
        'jabatan',
        'program',
        'lama_kerjasama',
        'scores',
        'avg_score',
        'satisfaction_pct',
        'apresiasi',
        'kendala',
        'aspek_peningkatan',
        'kesediaan_lanjut',
        'saran_harapan',
        'ip_address',
    ];

    protected $casts = [
        'scores' => 'array',
        'avg_score' => 'float',
        'satisfaction_pct' => 'float',
    ];

    /**
     * Full survey configuration (defaults in config/survey.php, overridden via settings["survey"]).
     */
    public static function surveyConfig(): array
    {
        return config('survey', require config_path('survey.php'));
    }

    /**
     * Struktur kategori x pernyataan Likert (bisa diedit dari admin Survey › Pengaturan Pertanyaan Survey).
     */
    public static function likertSections(): array
    {
        return array_values(self::surveyConfig()['likert_sections'] ?? []);
    }
}
