<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Card extends Model
{
    protected $fillable = [
        'dbf_id',
        'card_id',
        'name',
        'type',
        'set_name',
        'attack',
        'health',
        'cost',
        'text',
        'race',
        'races',
        'tech_level',
        'card_class',
        'rarity',
        'mechanics',
        'referenced_tags',
        'battlegrounds_premium_dbf_id',
        'is_battlegrounds_pool_minion',
        'elite',
        'hero_power_dbf_id',
        'artist',
    ];

    protected function casts(): array
    {
        return [
            'races' => 'array',
            'mechanics' => 'array',
            'referenced_tags' => 'array',
            'is_battlegrounds_pool_minion' => 'boolean',
            'elite' => 'boolean',
        ];
    }

    public function comps(): BelongsToMany
    {
        return $this->belongsToMany(Comp::class, 'comp_cards', 'card_dbf_id', 'comp_id', 'dbf_id', 'id')
            ->withPivot('role', 'sort_order');
    }
}
