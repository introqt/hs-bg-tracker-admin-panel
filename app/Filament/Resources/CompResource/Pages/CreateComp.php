<?php

namespace App\Filament\Resources\CompResource\Pages;

use App\Filament\Resources\CompResource;
use App\Models\CompCard;
use Filament\Resources\Pages\CreateRecord;

class CreateComp extends CreateRecord
{
    protected static string $resource = CompResource::class;

    protected function afterCreate(): void
    {
        $this->syncCards();
    }

    private function syncCards(): void
    {
        $record = $this->record;

        foreach ($this->data['coreCardIds'] ?? [] as $index => $dbfId) {
            CompCard::create([
                'comp_id' => $record->id,
                'card_dbf_id' => $dbfId,
                'role' => 'core',
                'sort_order' => $index,
            ]);
        }

        foreach ($this->data['addonCardIds'] ?? [] as $index => $dbfId) {
            CompCard::create([
                'comp_id' => $record->id,
                'card_dbf_id' => $dbfId,
                'role' => 'addon',
                'sort_order' => $index,
            ]);
        }
    }
}
