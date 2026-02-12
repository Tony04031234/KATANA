<?php

namespace App\Filament\Exports;

use App\Models\Lead;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class LeadExporter extends Exporter
{
    protected static ?string $model = Lead::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('merchant.shop_url')->label('Merchant'),
            ExportColumn::make('campaign.title')->label('Campaign'),
            ExportColumn::make('customer_email')->label('Email'),
            ExportColumn::make('order_value')->label('Order Value'),
            ExportColumn::make('created_at')->label('Captured At'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your lead export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    /**
     * Use sync connection so export runs in the same request.
     * This allows CSV download to work on Heroku without a queue worker.
     */
    public function getJobConnection(): ?string
    {
        return 'sync';
    }
}
