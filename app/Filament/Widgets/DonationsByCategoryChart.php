<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class DonationsByCategoryChart extends ChartWidget
{
    protected ?string $heading = 'Proporsi Donasi Berdasarkan Kategori';
    
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $categories = \App\Models\Category::withSum(['donations' => function ($query) {
            $query->where('payment_status', 'paid');
        }], 'amount')->get();

        $labels = $categories->pluck('name')->toArray();
        $data = $categories->pluck('donations_sum_amount')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi',
                    'data' => $data,
                    'backgroundColor' => [
                        '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#f97316'
                    ],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
