<?php

namespace App\Filament\DeskWidgets;

use App\Models\TripPlan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Trips', (string) TripPlan::query()->count())
                ->description('Tripcard records')
                ->color('primary'),
        ];
    }
}
