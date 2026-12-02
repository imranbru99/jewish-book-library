<?php

namespace App\Filament\DeskWidgets;

use App\Models\SeferBook;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Library', (string) SeferBook::query()->count())
                ->description('Sefarimshelf')
                ->color('primary'),
            Stat::make('Households', (string) CircleMember::query()->count())
                ->description('Judaism')
                ->color('success'),
        ];
    }
}
