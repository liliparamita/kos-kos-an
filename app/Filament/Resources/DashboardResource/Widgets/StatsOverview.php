<?php

namespace App\Filament\Resources\DashboardResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
{
    return [
        Stat::make('Total Kos', \App\Models\Kos::count()),
        Stat::make('Total User', \App\Models\User::count()),
        Stat::make('Total Transaksi', \App\Models\Transaksi::count()),
        Stat::make('Testimonial', \App\Models\Testimonial::count()),
    ];
}
}
