<?php

namespace App\Filament\Widgets;

use App\Models\Magang;
use Filament\Widgets\ChartWidget;

class MagangChart extends ChartWidget
{
    protected static ?string $heading = 'Pendaftar Magang per Bulan';

    protected function getData(): array
    {
        $data = Magang::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('F', mktime(0, 0, 0, $i, 1)); // Nama bulan
            $values[] = $data[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pendaftar',
                    'data' => $values,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Bisa diganti 'line'
    }
}
