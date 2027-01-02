<?php

namespace App\Filament\Resources\JobHirings\Pages;

use App\Filament\Resources\JobHirings\JobHiringResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewJobHiring extends ViewRecord
{
    protected static string $resource = JobHiringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
