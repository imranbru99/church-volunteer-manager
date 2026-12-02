<?php

namespace App\Filament\DeskWidgets;

use App\Models\ServeShift;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Rota', (string) ServeShift::query()->count())
                ->description('Servebench')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Christianity')
                ->color('success'),
        ];
    }
}
