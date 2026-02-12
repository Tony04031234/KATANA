<?php

namespace App\Filament\Resources\PlacementResource\RelationManagers;

use App\Models\Campaign;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class PlacementCreativesRelationManager extends RelationManager
{
    protected static string $relationship = 'placementCreatives';

    protected static ?string $title = 'Additional creatives (2 & 3)';

    protected static ?string $recordTitleAttribute = 'sort_order';

    /**
     * "No thanks" fallback: assign up to 2 more campaigns (Creative 2, Creative 3) for this placement.
     */
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('sort_order')
                    ->label('Position')
                    ->options([2 => 'Creative 2', 3 => 'Creative 3'])
                    ->required(),
                Forms\Components\Select::make('campaign_id')
                    ->label('Campaign')
                    ->options(Campaign::where('is_active', true)->pluck('title', 'id'))
                    ->searchable()
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Creative')
                    ->formatStateUsing(fn ($state) => 'Creative ' . $state),
                Tables\Columns\TextColumn::make('campaign.title')
                    ->label('Campaign'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Add creative 2 or 3')
                    ->visible(fn () => $this->getOwnerRecord()->placementCreatives()->count() < 2),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
