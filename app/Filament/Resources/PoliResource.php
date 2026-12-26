<?php
namespace App\Filament\Resources;
use App\Filament\Resources\PoliResource\Pages\ManagePoli;
use App\Models\Poli;
use Filament\Actions\{DeleteAction, EditAction};
use Filament\Forms\Components\{TextInput, Toggle};
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\{IconColumn, TextColumn};
use Filament\Tables\Table;

class PoliResource extends Resource
{
    protected static ?string $model = Poli::class;
    protected static ?string $modelLabel = 'Poli';
    protected static ?string $pluralModelLabel = 'Poli';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')->required()->maxLength(100),
            TextInput::make('kode')->required()->maxLength(3)->unique(ignoreRecord: true),
            Toggle::make('aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('kode'), TextColumn::make('nama')->searchable(), IconColumn::make('aktif')->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array { return ['index' => ManagePoli::route('/')]; }
}
