<?php

namespace App\Filament\Resources\CompResource\Pages;

use App\Filament\Resources\CompResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListComps extends ListRecords
{
    protected static string $resource = CompResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
