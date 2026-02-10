<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use UnitEnum;

class GettingStarted extends Page
{
    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Getting Started';

    protected static ?int $navigationSort = -1;

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static ?string $title = 'Getting Started — KATANA Guide';

    protected static string $routePath = '/getting-started';

    protected string $view = 'filament.pages.getting-started';
}
