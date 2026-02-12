<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MerchantResource\Pages;
use App\Http\Controllers\Api\SnippetController;
use App\Models\Lead;
use App\Models\Merchant;
use App\Models\Placement;
use BackedEnum;
use Filament\Actions\Action;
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

class MerchantResource extends Resource
{
    protected static ?string $model = Merchant::class;

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static UnitEnum|string|null $navigationGroup = 'Management';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Forms\Components\TextInput::make('shop_url')
                    ->label('Shop URL')
                    ->placeholder('store.myshopify.com')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Forms\Components\Select::make('status')
                    ->options([
                        'active'   => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->default('active')
                    ->required(),

                Forms\Components\TagsInput::make('blocked_domains')
                    ->label('Block competitor domains')
                    ->placeholder('competitor.com')
                    ->helperText('Advertiser destination domains to block on this store (one per line or comma-separated). Sensitive verticals are blocked by default.')
                    ->splitKeys(['Tab', ',']),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('shop_url')
                    ->label('Shop URL')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('placements_count')
                    ->label('Campaigns')
                    ->counts('placements')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active'   => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->actions([
                self::copySnippetAction(),
                EditAction::make(),
                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalDescription(function (Merchant $record) {
                        $leadCount = Lead::where('merchant_id', $record->id)->count();
                        $placementCount = Placement::where('merchant_id', $record->id)->count();

                        return "This will permanently delete {$record->shop_url} along with {$leadCount} lead(s) and {$placementCount} placement(s). This action cannot be undone.";
                    }),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Build the "Copy Snippet" action used in both table rows and the edit page.
     */
    public static function copySnippetAction(): Action
    {
        return Action::make('copySnippet')
            ->label('Copy Snippet')
            ->icon('heroicon-o-clipboard-document')
            ->color('info')
            ->modalHeading('Install Snippet')
            ->modalDescription('Copy this code and paste it into Shopify: Online Store > Themes > Customize > Checkout and accounts > Thank you > Custom Liquid')
            ->modalContent(fn (Merchant $record) => view('filament.components.snippet-modal', [
                'snippet' => self::generateSnippet($record),
            ]))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Close');
    }

    /**
     * Generate the inline snippet for a merchant.
     * Uses first placement id when available so admin can swap creatives remotely.
     */
    public static function generateSnippet(Merchant $record): string
    {
        $controller = new SnippetController();
        $katanaHost = rtrim(config('app.url'), '/');
        $placementId = $record->placements()->orderBy('id')->value('id');

        return $controller->buildInlineScript($katanaHost, $record->shop_url, $placementId);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMerchants::route('/'),
            'create' => Pages\CreateMerchant::route('/create'),
            'edit'   => Pages\EditMerchant::route('/{record}/edit'),
        ];
    }
}
