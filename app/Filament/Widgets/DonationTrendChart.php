<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\ChartWidget;

class DonationTrendChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Tren Donasi (6 Bulan Terakhir)';
    
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $from = now()->subMonths(5)->startOfMonth();
        $to = now()->endOfMonth();

        $results = Donation::where('payment_status', 'paid')
            ->whereBetween('created_at', [$from, $to])
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%Y-%m')"))
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(amount) as total")
            ->pluck('total', 'month');

        $data = [];
        $labels = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = \Illuminate\Support\Carbon::now()->subMonths($i);
            $key = $month->format('Y-m');
            $labels[] = $month->translatedFormat('M Y');
            $data[] = $results[$key] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi (Rp)',
                    'data' => $data,
                    'fill' => 'start',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor' => '#3b82f6',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
