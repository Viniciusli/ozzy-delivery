<?php

namespace App\Filament\Resources\CardapioResource\Pages;

use App\Filament\Resources\CardapioResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCardapios extends ListRecords
{
    protected static string $resource = CardapioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
