<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlacementResource\Pages;
use App\Models\Campaign;
use App\Models\Merchant;
use App\Models\Placement;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

class PlacementResource extends Resource
{
    protected static ?string $model = Placement::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-link';

    protected static UnitEnum|string|null $navigationGroup = 'Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Placements';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\Select::make('merchant_id')
                    ->label('Merchant')
                    ->options(Merchant::where('status', 'active')->pluck('shop_url', 'id'))
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('campaign_id')
                    ->label('Creative 1 (Campaign)')
                    ->helperText('First offer shown. Add Creative 2 & 3 below for "No thanks" fallback.')
                    ->options(Campaign::where('is_active', true)->pluck('title', 'id'))
                    ->searchable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('merchant.shop_url')
                    ->label('Merchant')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('campaign.title')
                    ->label('Campaign')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PlacementCreativesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPlacements::route('/'),
            'create' => Pages\CreatePlacement::route('/create'),
            'edit'   => Pages\EditPlacement::route('/{record}/edit'),
        ];
    }
}
