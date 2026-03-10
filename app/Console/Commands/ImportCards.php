<?php

namespace App\Console\Commands;

use App\Models\Card;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ImportCards extends Command
{
    protected $signature = 'cards:import';

    protected $description = 'Import Battlegrounds cards from HearthstoneJSON API';

    private const API_URL = 'https://api.hearthstonejson.com/v1/latest/enUS/cards.json';

    public function handle(): int
    {
        $this->info('Fetching cards from HearthstoneJSON API...');

        $response = Http::timeout(60)->get(self::API_URL);

        if (! $response->successful()) {
            $this->error('Failed to fetch cards. HTTP status: '.$response->status());

            return self::FAILURE;
        }

        $allCards = $response->json();
        $this->info('Total cards from API: '.count($allCards));

        // Filter BG cards
        $bgCards = array_filter($allCards, function ($card) {
            return ($card['set'] ?? '') === 'BATTLEGROUNDS'
                || in_array('BACON_CARD', $card['mechanics'] ?? [])
                || ($card['techLevel'] ?? 0) > 0;
        });

        $this->info('Battlegrounds cards found: '.count($bgCards));

        $added = 0;
        $updated = 0;

        foreach ($bgCards as $card) {
            $dbfId = $card['dbfId'] ?? null;
            if (! $dbfId) {
                continue;
            }

            $exists = Card::where('dbf_id', $dbfId)->exists();

            Card::updateOrCreate(
                ['dbf_id' => $dbfId],
                [
                    'card_id' => $card['id'] ?? '',
                    'name' => $card['name'] ?? '',
                    'type' => $card['type'] ?? 'MINION',
                    'set_name' => $card['set'] ?? null,
                    'attack' => $card['attack'] ?? null,
                    'health' => $card['health'] ?? null,
                    'cost' => $card['cost'] ?? null,
                    'text' => $card['text'] ?? null,
                    'race' => $card['race'] ?? null,
                    'races' => $card['races'] ?? null,
                    'tech_level' => $card['techLevel'] ?? null,
                    'card_class' => $card['cardClass'] ?? null,
                    'rarity' => $card['rarity'] ?? null,
                    'mechanics' => $card['mechanics'] ?? null,
                    'referenced_tags' => $card['referencedTags'] ?? null,
                    'battlegrounds_premium_dbf_id' => $card['battlegroundsPremiumDbfId'] ?? null,
                    'is_battlegrounds_pool_minion' => $card['isBattlegroundsPoolMinion'] ?? false,
                    'elite' => $card['elite'] ?? false,
                    'hero_power_dbf_id' => $card['heroPowerDbfId'] ?? null,
                    'artist' => $card['artist'] ?? null,
                ]
            );

            $exists ? $updated++ : $added++;
        }

        $total = Card::count();
        $this->info("Added: {$added}, Updated: {$updated}, Total in DB: {$total}");

        return self::SUCCESS;
    }
}
