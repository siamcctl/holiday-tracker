<?php

namespace App\Filament\Resources\JobHirings\Pages;

use App\Filament\Resources\JobHirings\JobHiringResource;
use App\Models\JobHiring;
use Filament\Resources\Pages\CreateRecord;
use Override;

class CreateJobHiring extends CreateRecord
{
    protected static string $resource = JobHiringResource::class;

    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {

        $latestJob = JobHiring::latest()->first();
        if (!$latestJob || !$latestJob->hiring_code) {
            $nextNumber = 1;
        } else {
            $lastNumber = (int) str_replace('JOB-', '', $latestJob->hiring_code);
            $nextNumber = $lastNumber + 1;
        }

        $data['hiring_code'] = 'JOB-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        $data['created_by'] = auth()->id();

        // dd($data);

        return $data;
    }
}
