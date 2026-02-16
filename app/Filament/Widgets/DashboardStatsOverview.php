<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class DashboardStatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Pendaftaran', \App\Models\Pendaftaran::count()),
            Card::make('Pendaftaran Menunggu', \App\Models\Pendaftaran::where('status', 'pending')->count()),
            Card::make('Total Berita', \App\Models\Berita::count()),
        ];
    }
}
