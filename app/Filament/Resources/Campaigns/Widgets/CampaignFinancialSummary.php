<?php

namespace App\Filament\Resources\Campaigns\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;

class CampaignFinancialSummary extends StatsOverviewWidget
{
    public ?Model $record = null;

    protected function getStats(): array
    {
        $campaign = $this->record;

        if (! $campaign) {
            return [];
        }

        $totalCollected = $campaign->current_amount ?? 0;
        $totalPlatformFee = $campaign->campaignDisbursements()->where('status', 'approved')->sum('platform_fee') ?? 0;
        $totalDisbursed = $campaign->campaignDisbursements()->where('status', 'approved')->sum('amount') ?? 0;
        $remainingBalance = $totalCollected - $totalPlatformFee - $totalDisbursed;

        return [
            Stat::make('Dana Terkumpul', 'Rp ' . number_format($totalCollected, 0, ',', '.'))
                ->description('Total dana kotor dari donatur')
                ->color('success'),
            Stat::make('Biaya Platform', 'Rp ' . number_format($totalPlatformFee, 0, ',', '.'))
                ->description('Total biaya hosting dari setiap pencairan')
                ->color('danger'),
            Stat::make('Dana Dicairkan', 'Rp ' . number_format($totalDisbursed, 0, ',', '.'))
                ->description('Total dana yang sudah ditarik')
                ->color('warning'),
            Stat::make('Sisa Saldo', 'Rp ' . number_format($remainingBalance, 0, ',', '.'))
                ->description('Dana bersih yang siap ditarik')
                ->color('primary'),
        ];
    }
}

