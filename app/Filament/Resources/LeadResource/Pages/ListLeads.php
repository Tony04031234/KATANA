<?php

namespace App\Filament\Resources\LeadResource\Pages;

use App\Filament\Exports\LeadExporter;
use App\Filament\Resources\LeadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLeads extends ListRecords
{
    protected static string $resource = LeadResource::class;

    // Auto-refresh every 15 seconds so new leads appear without manual refresh
    protected ?string $pollingInterval = '15s';

    protected function getHeaderActions(): array
    {
        return [
            Actions\ExportAction::make()
                ->exporter(LeadExporter::class)
                ->label('Export CSV'),
        ];
    }
}
