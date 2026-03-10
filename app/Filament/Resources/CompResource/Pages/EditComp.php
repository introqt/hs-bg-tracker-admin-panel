<?php

namespace App\Filament\Resources\CompResource\Pages;

use App\Filament\Resources\CompResource;
use App\Models\CompCard;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditComp extends EditRecord
{
    protected static string $resource = CompResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->syncCards();
    }

    private function syncCards(): void
    {
        $record = $this->record;

        // Clear existing
        CompCard::where('comp_id', $record->id)->delete();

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
