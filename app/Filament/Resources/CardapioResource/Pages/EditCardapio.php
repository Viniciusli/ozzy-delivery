<?php

namespace App\Filament\Resources\CardapioResource\Pages;

use App\Filament\Resources\CardapioResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCardapio extends EditRecord
{
    protected static string $resource = CardapioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
