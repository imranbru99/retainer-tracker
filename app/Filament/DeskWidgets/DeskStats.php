<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetainerMonth;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Retainers', (string) RetainerMonth::query()->count())
                ->description('Retainer records')
                ->color('primary'),
        ];
    }
}
