<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Merchant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Leads', Lead::count())
                ->description('All time')
                ->icon('heroicon-o-envelope'),

            Stat::make('Leads Today', Lead::whereDate('created_at', today())->count())
                ->description('Captured today')
                ->icon('heroicon-o-arrow-trending-up'),

            Stat::make('Active Merchants', Merchant::where('status', 'active')->count())
                ->description('Currently active')
                ->icon('heroicon-o-building-storefront'),
        ];
    }
}
