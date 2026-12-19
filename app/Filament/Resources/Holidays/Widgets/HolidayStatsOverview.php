<?php

namespace App\Filament\Resources\Holidays\Widgets;

use App\Filament\Resources\Holidays\Pages\ListHolidays;
use App\Models\Holiday;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageTable;

class HolidayStatsOverview extends StatsOverviewWidget
{
    use InteractsWithPageTable;

    protected ?string $pollingInterval = null;

    protected function getTablePage(): string
    {
        return ListHolidays::class;
    }


    protected function getStats(): array
    {
        $hoildays = Holiday::query();
        $total_holidays = $hoildays->count();
        $pending = (clone $hoildays)->where('status', 0)->count();
        $approved = (clone $hoildays)->where('status', 1)->count();
        $rejected = (clone $hoildays)->where('status', 2)->count();

        return [
            // Stat::make('Total Holidays', $this->getPageTableQuery()->count()),
            // Stat::make('Total Holidays', $this->tableRecordsCount),
            Stat::make('Total Holidays', $total_holidays),
            Stat::make('Approved Holidays', $approved),
            Stat::make('Pending Holidays', $pending),
            Stat::make('Rejected Holidays', $rejected),
        ];
    }
}
