<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use App\Models\Merchant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    // Auto-refresh every 10 seconds for near-real-time dashboard updates
    protected ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        // Single optimized query instead of 3 separate COUNT(*) queries
        $stats = \Illuminate\Support\Facades\Cache::remember('dashboard_stats', 15, function () {
            return \Illuminate\Support\Facades\DB::selectOne("
                SELECT
                    COUNT(*) as total,
                    COUNT(CASE WHEN DATE(created_at) = CURRENT_DATE THEN 1 END) as today,
                    COUNT(CASE WHEN created_at >= NOW() - INTERVAL '7 days' THEN 1 END) as this_week,
                    COALESCE(SUM(order_value), 0) as total_revenue
                FROM leads
            ");
        });

        $activeMerchants = \Illuminate\Support\Facades\Cache::remember('active_merchants_count', 30, function () {
            return Merchant::where('status', 'active')->count();
        });

        return [
            Stat::make('Total Leads', number_format($stats->total))
                ->description('All time')
                ->icon('heroicon-o-envelope'),

            Stat::make('Leads Today', number_format($stats->today))
                ->description('Captured today')
                ->icon('heroicon-o-arrow-trending-up')
                ->color($stats->today > 0 ? 'success' : 'gray'),

            Stat::make('Leads This Week', number_format($stats->this_week))
                ->description('Last 7 days')
                ->icon('heroicon-o-calendar-days')
                ->color($stats->this_week > 0 ? 'info' : 'gray'),

            Stat::make('Revenue Tracked', '$' . number_format($stats->total_revenue, 2))
                ->description('Total order value')
                ->icon('heroicon-o-currency-dollar')
                ->color($stats->total_revenue > 0 ? 'success' : 'gray'),

            Stat::make('Active Merchants', number_format($activeMerchants))
                ->description('Currently active')
                ->icon('heroicon-o-building-storefront'),
        ];
    }
}
