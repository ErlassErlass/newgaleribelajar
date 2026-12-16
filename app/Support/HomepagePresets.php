<?php

namespace App\Support;

/**
 * Preset icons, colors, and style mappings shared between the HomepageSettings
 * Filament page and the public welcome.blade.php view.
 */
class HomepagePresets
{
    public const ICONS = [
        'code' => [
            'label' => 'Koding (< />)',
            'path' => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
        ],
        'cpu' => [
            'label' => 'Robotika / Chip',
            'path' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z',
        ],
        'lms' => [
            'label' => 'LMS / Platform',
            'path' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
        ],
        'shield' => [
            'label' => 'Asesmen / Perisai',
            'path' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
        ],
        'clipboard' => [
            'label' => 'Kurikulum / Daftar',
            'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
        ],
        'user' => [
            'label' => 'Instruktur / Profil',
            'path' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
        ],
        'play' => [
            'label' => 'Interaktif / Play',
            'path' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664zM21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'badge' => [
            'label' => 'Sertifikat / Medali',
            'path' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
        ],
        'calendar' => [
            'label' => 'Pendampingan / Kalender',
            'path' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        ],
        'building' => [
            'label' => 'Sekolah / Gedung',
            'path' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
        ],
        'landmark' => [
            'label' => 'Yayasan / Institusi',
            'path' => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
        ],
        'scale' => [
            'label' => 'Dinas / Regulasi',
            'path' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3',
        ],
        'users' => [
            'label' => 'Mitra / Komunitas',
            'path' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
        ],
    ];

    public const COLORS = [
        'cyan' => [
            'label' => 'Biru Cyan (#219ebc)',
            'hex' => '#219ebc',
            'icon_bg' => 'bg-[#8ecae6]/20 text-[#219ebc]',
            'text' => 'text-[#219ebc]',
            'hover_border' => 'hover:border-[#219ebc]/60',
            'link' => 'text-[#219ebc] hover:text-[#023047]',
        ],
        'orange' => [
            'label' => 'Oranye (#fb8500)',
            'hex' => '#fb8500',
            'icon_bg' => 'bg-[#fb8500]/15 text-[#fb8500]',
            'text' => 'text-[#fb8500]',
            'hover_border' => 'hover:border-[#fb8500]/60',
            'link' => 'text-[#fb8500] hover:text-[#023047]',
        ],
        'navy' => [
            'label' => 'Biru Navy (#023047)',
            'hex' => '#023047',
            'icon_bg' => 'bg-[#8ecae6]/30 text-[#023047]',
            'text' => 'text-[#023047]',
            'hover_border' => 'hover:border-[#023047]/60',
            'link' => 'text-[#023047] hover:text-[#219ebc]',
        ],
        'yellow' => [
            'label' => 'Kuning Emas (#ffb703)',
            'hex' => '#c98a00',
            'icon_bg' => 'bg-[#ffb703]/20 text-[#b47a00]',
            'text' => 'text-[#b47a00]',
            'hover_border' => 'hover:border-[#ffb703]/60',
            'link' => 'text-[#b47a00] hover:text-[#023047]',
        ],
        'sky' => [
            'label' => 'Biru Langit (#0284c7)',
            'hex' => '#0284c7',
            'icon_bg' => 'bg-[#219ebc]/15 text-[#0284c7]',
            'text' => 'text-[#0284c7]',
            'hover_border' => 'hover:border-[#0284c7]/60',
            'link' => 'text-[#0284c7] hover:text-[#023047]',
        ],
    ];

    public const PROGRAM_SPANS = [
        'lg:col-span-2' => '1/3 lebar (3 kartu per baris)',
        'lg:col-span-3' => '1/2 lebar (2 kartu per baris)',
        'lg:col-span-6' => 'Lebar penuh (1 kartu per baris)',
    ];

    public const CTA_SUGGESTIONS = [
        '#contact',
        '#produk',
        '#solutions',
        '#program',
        '#collaborate',
        '/katalog',
        '/lms',
        '/artikel',
        '/gallery',
    ];

    public static function iconOptions(): array
    {
        return array_map(fn ($item) => $item['label'], self::ICONS);
    }

    public static function iconPath(?string $key): string
    {
        return self::ICONS[$key]['path'] ?? self::ICONS['code']['path'];
    }

    public static function colorOptions(): array
    {
        return array_map(fn ($item) => $item['label'], self::COLORS);
    }

    public static function color(?string $key): array
    {
        return self::COLORS[$key] ?? self::COLORS['cyan'];
    }
}
