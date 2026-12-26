<?php
namespace App\Filament\Resources;
use App\Filament\Resources\AntreanResource\Pages\ManageAntrean;
use App\Models\Antrean;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AntreanResource extends Resource
{
    protected static ?string $model = Antrean::class;
    protected static ?string $modelLabel = 'Antrean';
    protected static ?string $pluralModelLabel = 'Antrean Hari Ini';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('poli')->where('tanggal', Antrean::hariIni());
    }

    public static function table(Table $table): Table
    {
        return $table->poll('5s')->defaultSort('id')->columns([
            TextColumn::make('kode')->label('Nomor'),
            TextColumn::make('nama_pasien')->label('Pasien')->searchable(),
            TextColumn::make('poli.nama')->label('Poli'),
            TextColumn::make('status')->badge()->color(fn (string $state) => match ($state) {
                'dipanggil' => 'warning', 'selesai' => 'success', 'dilewati' => 'danger', default => 'gray',
            }),
        ])->filters([
            SelectFilter::make('poli')->relationship('poli', 'nama'),
        ])->recordActions([
            Action::make('panggil')->button()->action(fn (Antrean $record) => $record->panggil())
                ->visible(fn (Antrean $record) => $record->status !== 'selesai'),
            Action::make('selesai')->color('success')->action(fn (Antrean $record) => $record->update(['status' => 'selesai']))
                ->visible(fn (Antrean $record) => $record->status === 'dipanggil'),
            Action::make('lewati')->color('danger')->requiresConfirmation()->action(fn (Antrean $record) => $record->update(['status' => 'dilewati']))
                ->visible(fn (Antrean $record) => in_array($record->status, ['menunggu', 'dipanggil'])),
        ]);
    }

    public static function getPages(): array { return ['index' => ManageAntrean::route('/')]; }
}
