<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Partner;
use App\Models\Setting;
use App\Support\HomepagePresets;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Homepage content: hero texts & slider photos, the number boxes under the banner,
 * and each section's heading / visibility / cards.
 * Admin and Super Admin only. Saved to settings["homepage"], merged over config/homepage.php.
 */
class HomepageSettings extends Page
{
    /** Colors for the number boxes under the banner (their classes live in welcome.blade.php). */
    public const STAT_COLORS = [
        'sky' => 'Biru muda',
        'yellow' => 'Kuning',
        'orange' => 'Oranye',
        'blue' => 'Biru',
        'navy' => 'Biru tua',
    ];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Pengaturan Beranda';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(config('homepage'));
    }

    public function form(Schema $schema): Schema
    {
        $sections = [];
        foreach (config('homepage.sections') as $key => $sec) {
            $fields = [
                Toggle::make("sections.$key.visible")->label('Tampilkan bagian ini di beranda')->columnSpanFull(),
            ];
            if (array_key_exists('badge', $sec)) {
                $fields[] = TextInput::make("sections.$key.badge")->label('Label kecil')->maxLength(80);
            }
            $fields[] = TextInput::make("sections.$key.title")->label('Judul')->required()->maxLength(160)
                ->helperText($key === 'partners' ? 'Gunakan {jumlah} untuk jumlah sekolah mitra.' : null)
                ->columnSpan(array_key_exists('badge', $sec) ? 1 : 2);
            if (array_key_exists('subtitle', $sec)) {
                $fields[] = Textarea::make("sections.$key.subtitle")->label('Deskripsi')->rows(3)->maxLength(600)->columnSpanFull();
            }

            $fields = array_merge($fields, $this->sectionExtraFields($key));

            $sections[] = Section::make($sec['label'])
                ->description('#'.$key)
                ->columns(2)
                ->collapsible()
                ->collapsed()
                ->schema($fields);
        }

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make()->tabs([
                    Tab::make('Hero (bagian paling atas)')->icon('heroicon-o-sparkles')->columns(2)->schema([
                        TextInput::make('hero.badge')->label('Label kecil di atas judul')->maxLength(100)->columnSpanFull(),
                        TextInput::make('hero.title')->label('Judul')->required()->maxLength(120),
                        TextInput::make('hero.title_highlight')->label('Kata yang diwarnai (setelah judul)')->maxLength(40),
                        Textarea::make('hero.description')->label('Deskripsi')->rows(3)->maxLength(400)->columnSpanFull(),
                        TextInput::make('hero.cta_primary')->label('Teks Tombol 1 (Sekunder)')->required()->maxLength(40),
                        TextInput::make('hero.cta_primary_url')->label('Link Tujuan Tombol 1')->required()->maxLength(200)
                            ->datalist(HomepagePresets::CTA_SUGGESTIONS)
                            ->helperText('Contoh: /katalog, /lms, #produk, #contact'),
                        TextInput::make('hero.cta_secondary')->label('Teks Tombol 2 (Utama)')->required()->maxLength(40),
                        TextInput::make('hero.cta_secondary_url')->label('Link Tujuan Tombol 2')->required()->maxLength(200)
                            ->datalist(HomepagePresets::CTA_SUGGESTIONS)
                            ->helperText('Contoh: #contact, /katalog, https://wa.me/...'),
                        FileUpload::make('hero.image')->label('Foto slide pertama (bersama judul di atas)')
                            ->image()->imageEditor()->maxSize(3072)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->disk('uploads')->directory('uploads/home')
                            ->helperText('Kosong = memakai foto slide berikutnya.')
                            ->columnSpanFull(),
                        Repeater::make('hero.slides')->label('Slide berikutnya (banner geser)')
                            ->schema([
                                FileUpload::make('image')->label('Foto')->image()->imageEditor()->required()->maxSize(3072)
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->disk('uploads')->directory('uploads/home'),
                                TextInput::make('tag')->label('Label (pil kecil)')->maxLength(40),
                                TextInput::make('title')->label('Judul besar')->maxLength(80)
                                    ->helperText('Kosong = memakai Label.'),
                                TextInput::make('caption')->label('Keterangan')->maxLength(160)->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->minItems(1)->maxItems(6)
                            ->reorderable()->collapsible()
                            ->itemLabel(fn (array $state) => $state['tag'] ?? null)
                            ->columnSpanFull(),
                    ]),
                    Tab::make('Kotak Angka')->icon('heroicon-o-chart-bar')->schema([
                        Toggle::make('stats.visible')->label('Tampilkan kotak angka di bawah banner'),
                        Repeater::make('stats.items')->label('Kotak')
                            ->helperText(fn () => self::statTokensHelp())
                            ->schema([
                                TextInput::make('value')->label('Angka / teks besar')->required()->maxLength(30)
                                    ->placeholder('{sekolah}+'),
                                TextInput::make('label')->label('Kalimat di bawahnya')->required()->maxLength(60),
                                Select::make('color')->label('Warna')->options(self::STAT_COLORS)
                                    ->default('sky')->required()->native(false),
                            ])
                            ->columns(3)
                            ->minItems(1)->maxItems(8)
                            ->addActionLabel('Tambah kotak')
                            ->reorderable()->collapsible()
                            ->itemLabel(fn (array $state) => trim(($state['value'] ?? '').' · '.($state['label'] ?? ''), ' ·') ?: null),
                    ]),
                    Tab::make('Bagian Beranda')->icon('heroicon-o-squares-2x2')->schema($sections),
                ]),
            ]);
    }

    /** Extra per-section fields (card repeaters, photos, marquee speed) inside Tab "Bagian Beranda". */
    private function sectionExtraFields(string $key): array
    {
        return match ($key) {
            'partners' => [
                TextInput::make('sections.partners.loop_seconds')
                    ->label('Durasi 1 putaran looping (detik)')
                    ->numeric()->minValue(5)->maxValue(180)->default(45)->required()
                    ->suffix('detik')
                    ->helperText('Makin kecil angkanya = makin cepat logo sekolah bergerak. Bawaan: 45 detik.'),
            ],
            'solutions' => [
                Repeater::make('sections.solutions.items')
                    ->label('Kartu Solusi Sekolah')
                    ->schema([
                        TextInput::make('label')->label('Label kecil')->maxLength(30)->placeholder('Solusi 01'),
                        TextInput::make('title')->label('Judul solusi')->required()->maxLength(80),
                        Select::make('icon')->label('Ikon')->options(HomepagePresets::iconOptions())->default('code')->required()->native(false),
                        Select::make('color')->label('Warna')->options(HomepagePresets::colorOptions())->default('cyan')->required()->native(false),
                        Textarea::make('desc')->label('Deskripsi')->rows(2)->required()->maxLength(300)->columnSpanFull(),
                        TagsInput::make('points')->label('Poin keunggulan (tekan Enter tiap poin)')->columnSpanFull(),
                        TextInput::make('cta_text')->label('Teks tombol')->required()->maxLength(50)->default('Minta Penawaran Program'),
                        TextInput::make('cta_url')->label('Link tujuan')->required()->maxLength(200)->default('#contact')
                            ->datalist(HomepagePresets::CTA_SUGGESTIONS),
                    ])
                    ->columns(2)
                    ->minItems(1)->maxItems(8)
                    ->addActionLabel('Tambah kartu solusi')
                    ->reorderable()->collapsible()->collapsed()
                    ->itemLabel(fn (array $state) => trim(($state['label'] ?? '').' · '.($state['title'] ?? ''), ' ·') ?: null)
                    ->columnSpanFull(),
            ],
            'tentang' => [
                FileUpload::make('sections.tentang.image')->label('Foto Tentang Kami')
                    ->image()->imageEditor()->maxSize(3072)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->disk('uploads')->directory('uploads/home')
                    ->helperText('Disarankan rasio landscape 16:10, maks. 3 MB.')
                    ->columnSpanFull(),
                TextInput::make('sections.tentang.cta_text')->label('Teks tombol konsultasi')->required()->maxLength(60),
                TextInput::make('sections.tentang.cta_url')->label('Link tujuan tombol')->required()->maxLength(200)
                    ->datalist(HomepagePresets::CTA_SUGGESTIONS),
                Repeater::make('sections.tentang.items')
                    ->label('Kartu Keunggulan Erlass')
                    ->schema([
                        TextInput::make('title')->label('Judul keunggulan')->required()->maxLength(80),
                        Select::make('icon')->label('Ikon')->options(HomepagePresets::iconOptions())->default('clipboard')->required()->native(false),
                        Textarea::make('desc')->label('Deskripsi')->rows(2)->required()->maxLength(300)->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->minItems(1)->maxItems(8)
                    ->addActionLabel('Tambah keunggulan')
                    ->reorderable()->collapsible()->collapsed()
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->columnSpanFull(),
            ],
            'why-erlass' => [
                Repeater::make('sections.why-erlass.items')
                    ->label('Kartu Pilar Erlass')
                    ->helperText('Nomor urut otomatis 1, 2, 3... Kartu terakhir otomatis mendapat highlight biru gradien jika jumlahnya ganjil.')
                    ->schema([
                        TextInput::make('title')->label('Judul pilar')->required()->maxLength(80),
                        Textarea::make('desc')->label('Deskripsi')->rows(2)->required()->maxLength(350),
                    ])
                    ->minItems(1)->maxItems(8)
                    ->addActionLabel('Tambah pilar')
                    ->reorderable()->collapsible()->collapsed()
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->columnSpanFull(),
            ],
            'program' => [
                Repeater::make('sections.program.items')
                    ->label('Kartu Program Pendidikan')
                    ->schema([
                        TextInput::make('audience')->label('Label sasaran / audiens')->required()->maxLength(60),
                        TextInput::make('title')->label('Judul program')->required()->maxLength(80),
                        Select::make('color')->label('Warna aksen')->options(HomepagePresets::colorOptions())->default('cyan')->required()->native(false),
                        Select::make('span')->label('Ukuran kartu')->options(HomepagePresets::PROGRAM_SPANS)->default('lg:col-span-2')->required()->native(false),
                        Textarea::make('desc')->label('Deskripsi')->rows(2)->required()->maxLength(300)->columnSpanFull(),
                        TagsInput::make('points')->label('Poin program (tekan Enter tiap poin)')->columnSpanFull(),
                        TextInput::make('cta_text')->label('Teks tombol')->required()->maxLength(50)->default('Konsultasikan Program'),
                        TextInput::make('cta_url')->label('Link tujuan')->required()->maxLength(200)->default('#contact')
                            ->datalist(HomepagePresets::CTA_SUGGESTIONS),
                    ])
                    ->columns(2)
                    ->minItems(1)->maxItems(8)
                    ->addActionLabel('Tambah program')
                    ->reorderable()->collapsible()->collapsed()
                    ->itemLabel(fn (array $state) => trim(($state['audience'] ?? '').' · '.($state['title'] ?? ''), ' ·') ?: null)
                    ->columnSpanFull(),
            ],
            'collaborate' => [
                Repeater::make('sections.collaborate.items')
                    ->label('Kartu Kemitraan')
                    ->schema([
                        TextInput::make('title')->label('Judul mitra')->required()->maxLength(80),
                        Select::make('icon')->label('Ikon')->options(HomepagePresets::iconOptions())->default('building')->required()->native(false),
                        Select::make('color')->label('Warna ikon')->options(HomepagePresets::colorOptions())->default('cyan')->required()->native(false),
                        TextInput::make('cta_text')->label('Teks tombol')->required()->maxLength(60),
                        TextInput::make('cta_url')->label('Link tujuan')->required()->maxLength(200)->default('#contact')
                            ->datalist(HomepagePresets::CTA_SUGGESTIONS)
                            ->columnSpanFull(),
                        Textarea::make('desc')->label('Deskripsi')->rows(2)->required()->maxLength(300)->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->minItems(1)->maxItems(8)
                    ->addActionLabel('Tambah kartu kemitraan')
                    ->reorderable()->collapsible()->collapsed()
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)
                    ->columnSpanFull(),
            ],
            default => [],
        };
    }

    /** Explains the live codes, with today's values so the admin sees what each one shows. */
    private static function statTokensHelp(): string
    {
        $n = fn (int $v) => number_format($v, 0, ',', '.');

        return 'Isi angka langsung (mis. 100%, 50+) atau pakai kode yang dihitung otomatis: '
            .'{sekolah} = jumlah sekolah mitra (sekarang '.$n(Partner::count()).'), '
            .'{kontrak} = total program/SP sekolah mitra (sekarang '.$n((int) Partner::sum('total_deals')).'), '
            .'{kategori} = kategori produk aktif (sekarang '.$n(Category::where('is_active', true)->count()).'). '
            .'Maks. 8 kotak, seret untuk mengubah urutan.';
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan Beranda')->submit('save')->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Lihat Beranda')->color('gray')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(route('home'), true),
            Action::make('reset')->label('Kembalikan ke Bawaan')->color('danger')->icon('heroicon-o-arrow-uturn-left')
                ->requiresConfirmation()
                ->modalDescription('Semua teks, foto slider, kotak angka, kartu, dan pengaturan tampil/sembunyi di beranda dikembalikan ke bawaan.')
                ->action(function () {
                    Setting::where('key', 'homepage')->first()?->delete();
                    config(['homepage' => require config_path('homepage.php')]);
                    $this->form->fill(config('homepage'));
                    Notification::make()->title('Beranda dikembalikan ke bawaan')->success()->send();
                }),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $state['hero']['slides'] = array_values($state['hero']['slides'] ?? []);
        $state['stats']['items'] = array_values($state['stats']['items'] ?? []);

        foreach (['solutions', 'tentang', 'why-erlass', 'program', 'collaborate'] as $secKey) {
            if (isset($state['sections'][$secKey]['items'])) {
                $state['sections'][$secKey]['items'] = array_values($state['sections'][$secKey]['items']);
            }
        }

        // Labels are form captions, not content
        foreach ($state['sections'] ?? [] as $key => $sec) {
            unset($state['sections'][$key]['label']);
        }

        Setting::put('homepage', $state);

        Notification::make()->title('Beranda disimpan')->body('Perubahan langsung tampil di situs.')->success()->send();
    }
}
