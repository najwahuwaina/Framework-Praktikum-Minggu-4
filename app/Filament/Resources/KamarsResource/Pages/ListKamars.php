<?php

namespace App\Filament\Resources\KamarsResource\Pages;

use App\Filament\Resources\KamarsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListKamars extends ListRecords
{
    protected static string $resource = KamarsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
