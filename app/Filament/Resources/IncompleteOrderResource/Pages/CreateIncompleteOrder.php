<?php

namespace App\Filament\Resources\IncompleteOrderResource\Pages;

use App\Filament\Resources\IncompleteOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateIncompleteOrder extends CreateRecord
{
    protected static string $resource = IncompleteOrderResource::class;
}
