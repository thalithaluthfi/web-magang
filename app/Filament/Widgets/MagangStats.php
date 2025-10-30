<?php

namespace App\Filament\Widgets;

use App\Models\Magang;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class MagangStats extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Pendaftar', Magang::count())
                ->description('Semua status')
                ->color('primary'),

            Card::make('Diterima', Magang::where('status', 'diterima')->count())
                ->description('Mahasiswa yang lolos')
                ->color('success'),

            Card::make('Ditolak', Magang::where('status', 'ditolak')->count())
                ->description('Mahasiswa yang tidak lolos')
                ->color('danger'),
        ];
    }
}
