<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->external_id ?? $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'tier' => $this->tier,
            'tierRank' => $this->tier_rank,
            'previousTier' => $this->previous_tier,
            'difficulty' => $this->difficulty,
            'coreCardIds' => $this->coreCards->pluck('dbf_id')->values()->all(),
            'addonCardIds' => $this->addonCards->pluck('dbf_id')->values()->all(),
            'summary' => $this->summary,
            'howToPlay' => $this->how_to_play,
            'whenToCommit' => $this->when_to_commit,
            'lastUpdated' => $this->last_updated?->toISOString(),
            'tierLastUpdated' => $this->tier_last_updated?->toISOString(),
            'hidden' => $this->hidden,
            'representativeCardId' => $this->representative_card_id,
        ];
    }
}
