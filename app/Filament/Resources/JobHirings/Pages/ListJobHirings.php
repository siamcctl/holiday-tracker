<?php

namespace App\Filament\Resources\JobHirings\Pages;

use App\Filament\Resources\JobHirings\JobHiringResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListJobHirings extends ListRecords
{
    protected static string $resource = JobHiringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
