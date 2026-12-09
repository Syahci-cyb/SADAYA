<?php

namespace App\Filament\Resources\Donations\Widgets;

use App\Models\Donation;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class DonationStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $totalDonations = Donation::count();
        $totalPaid = Donation::where('payment_status', 'paid')->sum('amount');
        $totalPending = Donation::where('payment_status', 'pending')->sum('amount');

        return [
            Stat::make('Total Transaksi', $totalDonations)
                ->description('Seluruh donasi yang masuk')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),
            Stat::make('Total Lunas', Number::currency($totalPaid, 'IDR', 'id'))
                ->description('Dana terkumpul yang berhasil (paid)')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Menunggu Pembayaran', Number::currency($totalPending, 'IDR', 'id'))
                ->description('Pembayaran pending')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
