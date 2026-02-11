<?php

namespace App\Filament\Widgets;

use App\Models\Lead;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class RecentLeads extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Recent Leads';

    // Auto-refresh every 10 seconds for near-real-time lead feed
    protected ?string $pollingInterval = '10s';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Lead::query()
                    ->with(['merchant', 'campaign'])
                    ->latest()
                    ->limit(10)
            )
            ->columns([
                Tables\Columns\TextColumn::make('merchant.shop_url')
                    ->label('Merchant'),

                Tables\Columns\TextColumn::make('campaign.title')
                    ->label('Campaign')
                    ->limit(30),

                Tables\Columns\TextColumn::make('customer_email')
                    ->label('Email'),

                Tables\Columns\TextColumn::make('order_value')
                    ->label('Order Value')
                    ->money('AUD'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Captured')
                    ->since(),
            ])
            ->paginated(false);
    }
}
