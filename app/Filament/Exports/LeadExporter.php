<?php

namespace App\Filament\Exports;

use App\Models\Lead;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class LeadExporter extends Exporter
{
    protected static ?string $model = Lead::class;

    /**
     * Klaviyo-friendly columns per MVP spec.
     */
    public static function getColumns(): array
    {
        return [
            ExportColumn::make('campaign.title')->label('campaign_name'),
            ExportColumn::make('merchant.shop_url')->label('merchant_a_name'),
            ExportColumn::make('campaign.title')->label('merchant_b_name'), // advertiser offer name
            ExportColumn::make('customer_email')->label('customer_email'),
            ExportColumn::make('created_at')->label('click_timestamp')->dateTime(),
            ExportColumn::make('action_type')->label('action_type')->state(fn () => 'yes'), // all leads are "yes" clicks
            ExportColumn::make('campaign_id')->label('creative_id'),
            ExportColumn::make('click_id')->label('click_id'),
        ];
    }

    public function getFileName(Export $export): string
    {
        $dateRange = now()->format('Y-m-d_His');
        return "katana_leads_export_{$dateRange}.csv";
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
