<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'dbfId' => $this->dbf_id,
            'id' => $this->card_id,
            'name' => $this->name,
            'type' => $this->type,
            'set' => $this->set_name,
            'attack' => $this->attack,
            'health' => $this->health,
            'cost' => $this->cost,
            'text' => $this->text,
            'race' => $this->race,
            'races' => $this->races,
            'techLevel' => $this->tech_level,
            'cardClass' => $this->card_class,
            'rarity' => $this->rarity,
            'mechanics' => $this->mechanics,
            'referencedTags' => $this->referenced_tags,
            'battlegroundsPremiumDbfId' => $this->battlegrounds_premium_dbf_id,
            'isBattlegroundsPoolMinion' => $this->is_battlegrounds_pool_minion,
            'elite' => $this->elite,
            'heroPowerDbfId' => $this->hero_power_dbf_id,
            'artist' => $this->artist,
        ];
    }
}
