<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use App\Models\CampaignDisbursement;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class FinancialReportStats extends BaseWidget
{
    public ?string $fromDate = null;
    public ?string $toDate = null;
    public ?string $categoryId = null;

    protected function getStats(): array
    {
        $donations = Donation::query()
            ->where('payment_status', 'paid')
            ->when($this->fromDate, fn ($query) => $query->whereDate('created_at', '>=', $this->fromDate))
            ->when($this->toDate, fn ($query) => $query->whereDate('created_at', '<=', $this->toDate))
            ->when($this->categoryId, fn ($query) => $query->where('category_id', $this->categoryId))
            ->sum('amount');

        $disbursements = CampaignDisbursement::query()
            ->where('status', 'approved')
            ->when($this->fromDate, fn ($query) => $query->whereDate('disbursement_date', '>=', $this->fromDate))
            ->when($this->toDate, fn ($query) => $query->whereDate('disbursement_date', '<=', $this->toDate))
            ->sum('amount');

        $count = Donation::where('payment_status', 'paid')
            ->when($this->fromDate, fn ($query) => $query->whereDate('created_at', '>=', $this->fromDate))
            ->when($this->toDate, fn ($query) => $query->whereDate('created_at', '<=', $this->toDate))
            ->count();

        return [
            Stat::make('Total Donasi', 'Rp ' . number_format($donations, 0, ',', '.'))
                ->description('Pemasukan terverifikasi')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('primary'),
            Stat::make('Penyaluran', 'Rp ' . number_format($disbursements, 0, ',', '.'))
                ->description('Dana tersalurkan')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
            Stat::make('Saldo Akhir', 'Rp ' . number_format($donations - $disbursements, 0, ',', '.'))
                ->description('Dana tersedia')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Transaksi', $count)
                ->description('Jumlah donasi masuk')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('gray'),
        ];
    }
}
