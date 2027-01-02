<?php

namespace App\Filament\Resources\JobHirings\Pages;

use App\Filament\Resources\JobHirings\JobHiringResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Override;

class EditJobHiring extends EditRecord
{
    protected static string $resource = JobHiringResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    #[Override]
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Status (Tracking)
        $userId = auth()->id();
        $now = now();

        // dd($data);

        if (isset($data['manager_status']) && $data['manager_status'] !== $this->record->manager_status) {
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
        if (isset($data['hr_status']) && $data['hr_status'] !== $this->record->hr_status) {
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
        if (isset($data['admin_status']) && $data['admin_status'] !== $this->record->admin_status) {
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

        return $data;
    }
}
