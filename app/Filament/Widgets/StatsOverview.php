<?php

namespace App\Filament\Widgets;

use App\Models\Card;
use App\Models\Comp;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $totalCards = Card::count();
        $bgCards = Card::where('set_name', 'BATTLEGROUNDS')->count();
        $poolMinions = Card::where('is_battlegrounds_pool_minion', true)->count();

        $totalComps = Comp::count();
        $visibleComps = Comp::where('hidden', false)->count();
        $hiddenComps = $totalComps - $visibleComps;

        $tierCounts = Comp::where('hidden', false)
            ->selectRaw('tier, count(*) as count')
            ->groupBy('tier')
            ->orderBy('tier')
            ->pluck('count', 'tier');

        $tierSummary = collect([1 => 'S', 2 => 'A', 3 => 'B', 4 => 'C', 5 => 'D'])
            ->map(fn ($label, $tier) => "{$label}:{$tierCounts->get($tier, 0)}")
            ->implode(' ');

        return [
            Stat::make('BG Cards', $bgCards)
                ->description("{$totalCards} total, {$poolMinions} in pool")
                ->icon('heroicon-o-rectangle-stack'),
            Stat::make('Comps', $visibleComps)
                ->description("{$hiddenComps} hidden")
                ->icon('heroicon-o-puzzle-piece'),
            Stat::make('Tier Distribution', $tierSummary)
                ->icon('heroicon-o-chart-bar'),
        ];
    }
}
