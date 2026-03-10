<?php

namespace App\Console\Commands;

use App\Models\Card;
use App\Models\Comp;
use App\Models\CompCard;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SeedFromJson extends Command
{
    protected $signature = 'data:seed-from-json {path : Path to bg-data.json}';

    protected $description = 'Import cards and comps from existing bg-data.json';

    public function handle(): int
    {
        $path = $this->argument('path');

        if (! file_exists($path)) {
            $this->error("File not found: {$path}");

            return self::FAILURE;
        }

        $data = json_decode(file_get_contents($path), true);

        if (! $data || ! isset($data['cards'], $data['comps'])) {
            $this->error('Invalid JSON structure. Expected "cards" and "comps" keys.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($data) {
            $this->importCards($data['cards']);
            $this->importComps($data['comps']);
        });

        return self::SUCCESS;
    }

    private function importCards(array $cards): void
    {
        $count = 0;

        foreach ($cards as $card) {
            Card::updateOrCreate(
                ['dbf_id' => $card['dbfId']],
                [
                    'card_id' => $card['id'],
                    'name' => $card['name'],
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
            $count++;
        }

        $this->info("Imported {$count} cards.");
    }

    private function importComps(array $comps): void
    {
        $compCount = 0;

        foreach ($comps as $compData) {
            $comp = Comp::updateOrCreate(
                ['external_id' => $compData['id']],
                [
                    'name' => $compData['name'],
                    'slug' => $compData['slug'],
                    'tier' => $compData['tier'],
                    'tier_rank' => $compData['tierRank'] ?? 0,
                    'previous_tier' => $compData['previousTier'] ?? null,
                    'difficulty' => $compData['difficulty'],
                    'summary' => $compData['summary'] ?? null,
                    'how_to_play' => $compData['howToPlay'] ?? null,
                    'when_to_commit' => $compData['whenToCommit'] ?? null,
                    'representative_card_id' => $compData['representativeCardId'] ?? null,
                    'hidden' => $compData['hidden'] ?? false,
                    'last_updated' => isset($compData['lastUpdated']) ? $compData['lastUpdated'] : null,
                    'tier_last_updated' => isset($compData['tierLastUpdated']) ? $compData['tierLastUpdated'] : null,
                ]
            );

            // Clear existing card associations
            CompCard::where('comp_id', $comp->id)->delete();

            // Core cards
            foreach (($compData['coreCardIds'] ?? []) as $index => $dbfId) {
                CompCard::create([
                    'comp_id' => $comp->id,
                    'card_dbf_id' => $dbfId,
                    'role' => 'core',
                    'sort_order' => $index,
                ]);
            }

            // Addon cards
            foreach (($compData['addonCardIds'] ?? []) as $index => $dbfId) {
                CompCard::create([
                    'comp_id' => $comp->id,
                    'card_dbf_id' => $dbfId,
                    'role' => 'addon',
                    'sort_order' => $index,
                ]);
            }

            $compCount++;
        }

        $this->info("Imported {$compCount} comps.");
    }
}
