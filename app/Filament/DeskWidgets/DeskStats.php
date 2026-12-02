<?php

namespace App\Filament\DeskWidgets;

use App\Models\BooksPulse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Books', (string) BooksPulse::query()->count())
                ->description('Books records')
                ->color('primary'),
        ];
    }
}
