<?php

namespace App\Filament\Resources\Holidays\Pages;

use App\Filament\Resources\Holidays\HolidayResource;
use App\Filament\Resources\Holidays\Widgets\HolidayStatsOverview;
use App\Filament\Resources\Holidays\Widgets\LatestNoticeWidget;
use Filament\Actions\CreateAction;
use Filament\Pages\Concerns\ExposesTableToWidgets;
use Filament\Resources\Pages\ListRecords;

class ListHolidays extends ListRecords
{
    use ExposesTableToWidgets;

    protected static string $resource = HolidayResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            // LatestNoticeWidget::class,
            HolidayStatsOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
