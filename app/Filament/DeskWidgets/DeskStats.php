<?php

namespace App\Filament\DeskWidgets;

use App\Models\DocTemplate;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Templates', (string) DocTemplate::query()->count())
                ->description('Doctemplate records')
                ->color('primary'),
        ];
    }
}
