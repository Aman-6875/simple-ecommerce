<?php

namespace App\Filament\Resources\IncompleteOrderResource\Pages;

use App\Filament\Resources\IncompleteOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIncompleteOrder extends EditRecord
{
    protected static string $resource = IncompleteOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
