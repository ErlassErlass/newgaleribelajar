<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Public satisfaction survey configuration (/survey): header texts, identity options,
 * Likert categories & statements, and evaluation questions.
 * Admin and Super Admin only. Saved to settings["survey"], merged over config/survey.php.
 */
class SurveySettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Survey';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Pengaturan Pertanyaan Survey';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(self::formattedConfig());
    }

    private static function formattedConfig(): array
    {
        $cfg = config('survey');
        foreach ($cfg['likert_sections'] ?? [] as $i => $sec) {
            $cfg['likert_sections'][$i]['items'] = array_map(
                fn ($item) => is_array($item) ? $item : ['text' => $item],
                $sec['items'] ?? []
            );
        }

        return $cfg;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make()->tabs([
                    Tab::make('Header & Bagian A (Identitas)')->icon('heroicon-o-identification')->schema([
                        Section::make('Header Halaman Survey')->columns(2)->schema([
                            TextInput::make('header.badge')->label('Label kecil di atas judul')->maxLength(100),
                            TextInput::make('header.title')->label('Judul utama')->required()->maxLength(160),
                            Textarea::make('header.subtitle')->label('Deskripsi pengantar')->rows(2)->maxLength(400)->columnSpanFull(),
                        ]),
                        Section::make('Pilihan Identitas Responden (Bagian A)')->columns(1)->schema([
                            TagsInput::make('identity.jabatan_options')->label('Pilihan 1. Jabatan (tekan Enter untuk menambah)')
                                ->required()
                                ->helperText('Biarkan opsi "Lainnya" di akhir jika responden boleh mengetik jabatan sendiri.'),
                            TagsInput::make('identity.program_options')->label('Pilihan 2. Program Ekstrakurikuler')
                                ->required()
                                ->helperText('Biarkan opsi "Lainnya" di akhir jika responden boleh mengetik program sendiri.'),
                            TagsInput::make('identity.lama_kerjasama_options')->label('Pilihan 3. Lama Kerja Sama')
                                ->required(),
                        ]),
                    ]),

                    Tab::make('Bagian B (Pertanyaan Penilaian 1–5)')->icon('heroicon-o-star')->schema([
                        Repeater::make('likert_sections')
                            ->label('Kategori & Daftar Pernyataan Penilaian')
                            ->helperText('Ubah, tambah, hapus, atau seret urutan kategori dan pernyataan di dalamnya. Kode unik terisi otomatis jika dikosongkan.')
                            ->schema([
                                TextInput::make('title')->label('Judul kategori')->required()->maxLength(120),
                                TextInput::make('key')->label('Kode unik (opsional)')->maxLength(50)->alphaDash()
                                    ->helperText('Kosong = dibuat otomatis dari judul.'),
                                Textarea::make('subtitle')->label('Keterangan kategori')->rows(2)->maxLength(250)->columnSpanFull(),
                                Repeater::make('items')
                                    ->label('Daftar pernyataan skala 1–5')
                                    ->schema([
                                        TextInput::make('text')->label('Pernyataan')->required()->maxLength(255),
                                    ])
                                    ->minItems(1)
                                    ->addActionLabel('Tambah pernyataan')
                                    ->reorderable()
                                    ->itemLabel(fn (array $state) => $state['text'] ?? null)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->minItems(1)
                            ->addActionLabel('Tambah kategori penilaian')
                            ->reorderable()
                            ->collapsible()
                            ->collapsed()
                            ->itemLabel(fn (array $state) => $state['title'] ?? null),
                    ]),

                    Tab::make('Bagian C (Evaluasi & Masukan)')->icon('heroicon-o-chat-bubble-bottom-center-text')->schema([
                        TextInput::make('evaluation.apresiasi_label')->label('Pertanyaan 1 (Apresiasi)')->required()->maxLength(255),
                        TextInput::make('evaluation.kendala_label')->label('Pertanyaan 2 (Kendala)')->required()->maxLength(255),
                        TextInput::make('evaluation.aspek_peningkatan_label')->label('Pertanyaan 3 (Aspek Peningkatan)')->required()->maxLength(255),
                        TextInput::make('evaluation.kesediaan_lanjut_label')->label('Pertanyaan 4 (Kesediaan Melanjutkan Kerja Sama)')->required()->maxLength(255),
                        TagsInput::make('evaluation.kesediaan_lanjut_options')->label('Pilihan jawaban Pertanyaan 4')->required(),
                        TextInput::make('evaluation.saran_harapan_label')->label('Pertanyaan 5 (Saran & Harapan)')->required()->maxLength(255),
                    ]),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan Pertanyaan Survey')->submit('save')->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')->label('Lihat Halaman Survey')->color('gray')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(route('survey.index'), true),
            Action::make('reset')->label('Kembalikan ke Bawaan')->color('danger')->icon('heroicon-o-arrow-uturn-left')
                ->requiresConfirmation()
                ->modalDescription('Semua pertanyaan, kategori penilaian, dan pilihan di halaman /survey akan dikembalikan ke bawaan.')
                ->action(function () {
                    Setting::where('key', 'survey')->first()?->delete();
                    config(['survey' => require config_path('survey.php')]);
                    $this->form->fill(self::formattedConfig());
                    Notification::make()->title('Pertanyaan survey dikembalikan ke bawaan')->success()->send();
                }),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach (['jabatan_options', 'program_options', 'lama_kerjasama_options'] as $optKey) {
            $state['identity'][$optKey] = array_values($state['identity'][$optKey] ?? []);
        }
        $state['evaluation']['kesediaan_lanjut_options'] = array_values($state['evaluation']['kesediaan_lanjut_options'] ?? []);

        $usedKeys = [];
        $sections = [];
        foreach (array_values($state['likert_sections'] ?? []) as $i => $sec) {
            $baseKey = filled($sec['key'] ?? null)
                ? Str::slug($sec['key'], '_')
                : Str::slug($sec['title'] ?? 'kategori_'.($i + 1), '_');
            $baseKey = $baseKey ?: 'kategori_'.($i + 1);
            $key = $baseKey;
            $n = 2;
            while (in_array($key, $usedKeys, true)) {
                $key = $baseKey.'_'.$n++;
            }
            $usedKeys[] = $key;

            $sec['key'] = $key;
            $sec['items'] = array_values(array_filter(array_map(
                fn ($item) => is_array($item) ? ($item['text'] ?? '') : $item,
                $sec['items'] ?? []
            ), fn ($s) => filled($s)));
            $sections[] = $sec;
        }
        $state['likert_sections'] = $sections;

        Setting::put('survey', $state);

        Notification::make()->title('Pertanyaan survey disimpan')->body('Perubahan langsung aktif di halaman /survey.')->success()->send();
    }
}
