<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Comp extends Model
{
    protected $fillable = [
        'external_id',
        'name',
        'slug',
        'tier',
        'tier_rank',
        'previous_tier',
        'difficulty',
        'summary',
        'how_to_play',
        'when_to_commit',
        'representative_card_id',
        'hidden',
        'last_updated',
        'tier_last_updated',
    ];

    protected function casts(): array
    {
        return [
            'hidden' => 'boolean',
            'last_updated' => 'datetime',
            'tier_last_updated' => 'datetime',
        ];
    }

    public function coreCards(): BelongsToMany
    {
        return $this->belongsToMany(Card::class, 'comp_cards', 'comp_id', 'card_dbf_id', 'id', 'dbf_id')
            ->wherePivot('role', 'core')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function addonCards(): BelongsToMany
    {
        return $this->belongsToMany(Card::class, 'comp_cards', 'comp_id', 'card_dbf_id', 'id', 'dbf_id')
            ->wherePivot('role', 'addon')
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }
}
