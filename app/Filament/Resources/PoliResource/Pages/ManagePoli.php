<?php
namespace App\Filament\Resources\PoliResource\Pages;
use App\Filament\Resources\PoliResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManagePoli extends ManageRecords
{
    protected static string $resource = PoliResource::class;
    protected function getHeaderActions(): array { return [CreateAction::make()]; }
}
