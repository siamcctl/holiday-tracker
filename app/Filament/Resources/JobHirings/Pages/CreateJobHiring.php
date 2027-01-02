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

        // Generate (Job Code)
        $latestJob = JobHiring::latest()->first();
        if (!$latestJob || !$latestJob->hiring_code) {
            $nextNumber = 1;
        } else {
            $lastNumber = (int) str_replace('JOB-', '', $latestJob->hiring_code);
            $nextNumber = $lastNumber + 1;
        }

        $data['hiring_code'] = 'JOB-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);

        $data['created_by'] = auth()->id();

        // Type (role)

        // Status (Tracking)
        $userId = auth()->id();
        $now = now();

        if (isset($data['manager_status'])) {
            if ($data['manager_status'] == '0') {
                $data['manager_pending_by'] = $userId;
                $data['manager_pending_at'] = $now;
            }
            if ($data['manager_status'] == '1') {
                $data['manager_approved_by'] = $userId;
                $data['manager_approved_at'] = $now;
            }
            if ($data['manager_status'] == '2') {
                $data['manager_on_hold_by'] = $userId;
                $data['manager_on_hold_at'] = $now;
            }
            if ($data['manager_status'] == '3') {
                $data['manager_rejected_by'] = $userId;
                $data['manager_rejected_at'] = $now;
            }
        }
        if (isset($data['hr_status'])) {
            if ($data['hr_status'] == '0') {
                $data['hr_pending_by'] = $userId;
                $data['hr_pending_at'] = $now;
            }
            if ($data['hr_status'] == '1') {
                $data['hr_approved_by'] = $userId;
                $data['hr_approved_at'] = $now;
            }
            if ($data['hr_status'] == '2') {
                $data['hr_on_hold_by'] = $userId;
                $data['hr_on_hold_at'] = $now;
            }
            if ($data['hr_status'] == '3') {
                $data['hr_rejected_by'] = $userId;
                $data['hr_rejected_at'] = $now;
            }
        }
        if (isset($data['admin_status'])) {
            if ($data['admin_status'] == '0') {
                $data['admin_pending_by'] = $userId;
                $data['admin_pending_at'] = $now;
            }
            if ($data['admin_status'] == '1') {
                $data['admin_approved_by'] = $userId;
                $data['admin_approved_at'] = $now;
            }
            if ($data['admin_status'] == '2') {
                $data['admin_on_hold_by'] = $userId;
                $data['admin_on_hold_at'] = $now;
            }
            if ($data['admin_status'] == '3') {
                $data['admin_rejected_by'] = $userId;
                $data['admin_rejected_at'] = $now;
            }
        }

        // dd($data);

        return $data;
    }
}
