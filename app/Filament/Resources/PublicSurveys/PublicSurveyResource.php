<?php

namespace App\Filament\Resources\PublicSurveys;

use App\Filament\Resources\PublicSurveys\Pages\ListPublicSurveys;
use App\Filament\Resources\PublicSurveys\Pages\ViewPublicSurvey;
use App\Models\PublicSurvey;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class PublicSurveyResource extends Resource
{
    protected static ?string $model = PublicSurvey::class;

    protected static ?string $modelLabel = 'Hasil Survey';

    protected static ?string $pluralModelLabel = 'Hasil Survey Kepuasan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string|UnitEnum|null $navigationGroup = 'Survey';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Hasil Survey Kepuasan';

    protected static ?string $recordTitleAttribute = 'school_name';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Responden')->columns(3)->schema([
                TextEntry::make('school_name')->label('Sekolah / Instansi'),
                TextEntry::make('respondent_name')->label('Nama')->placeholder('—'),
                TextEntry::make('respondent_phone')->label('No. WhatsApp')->placeholder('—'),
                TextEntry::make('jabatan')->label('Jabatan'),
                TextEntry::make('program')->label('Program'),
                TextEntry::make('lama_kerjasama')->label('Lama Kerja Sama'),
            ]),
            Section::make('Ringkasan Skor')->columns(3)->schema([
                TextEntry::make('avg_score')->label('Rata-rata Skor')->suffix(' / 5'),
                TextEntry::make('satisfaction_pct')->label('Tingkat Kepuasan')->suffix('%')->badge()->color('success'),
                TextEntry::make('kesediaan_lanjut')->label('Kesediaan Lanjut')->badge(),
            ]),
            Section::make('Evaluasi & Masukan')->columns(1)->schema([
                TextEntry::make('apresiasi')->label('Apresiasi')->placeholder('—'),
                TextEntry::make('kendala')->label('Kendala / Kekurangan')->placeholder('—'),
                TextEntry::make('aspek_peningkatan')->label('Aspek Peningkatan')->placeholder('—'),
                TextEntry::make('saran_harapan')->label('Saran & Harapan')->placeholder('—'),
            ]),
            Section::make('Rincian Skor per Pernyataan')->schema([
                KeyValueEntry::make('scores_summary')
                    ->label('')
                    ->state(fn (PublicSurvey $record) => collect($record->scores ?? [])
                        ->mapWithKeys(fn ($item, $k) => [
                            (($item['kategori'] ?? $k).' — '.($item['pernyataan'] ?? '')) => ($item['skor'] ?? '-').' / 5',
                        ])->all()),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('school_name')->label('Sekolah / Instansi')->searchable()->sortable(),
                TextColumn::make('jabatan')->label('Jabatan')->sortable(),
                TextColumn::make('program')->label('Program')->badge()->sortable(),
                TextColumn::make('avg_score')->label('Skor')->suffix(' / 5')->sortable(),
                TextColumn::make('satisfaction_pct')->label('Kepuasan')->suffix('%')->badge()
                    ->color(fn ($state) => $state >= 80 ? 'success' : ($state >= 60 ? 'warning' : 'danger'))
                    ->sortable(),
                TextColumn::make('kesediaan_lanjut')->label('Lanjut?')->badge()->sortable(),
                TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('program')->label('Program')
                    ->options(fn () => PublicSurvey::query()->distinct()->pluck('program', 'program')->all()),
                SelectFilter::make('kesediaan_lanjut')->label('Kesediaan Lanjut')
                    ->options(fn () => PublicSurvey::query()->distinct()->pluck('kesediaan_lanjut', 'kesediaan_lanjut')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPublicSurveys::route('/'),
            'view' => ViewPublicSurvey::route('/{record}'),
        ];
    }
}
