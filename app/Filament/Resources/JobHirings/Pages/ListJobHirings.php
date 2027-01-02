<?php

namespace App\Filament\Resources\JobHirings\Pages;

use App\Filament\Resources\JobHirings\JobHiringResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListJobHirings extends ListRecords
{
    protected static string $resource = JobHiringResource::class;

    public function getTabs(): array
    {
        return [
            'all' => Tab::make()
                ->icon('heroicon-m-bars-3')
                ->extraAttributes(['title' => 'All Job Hirings']),
            'Manager' => Tab::make()
                ->icon('heroicon-m-check-circle')
                ->extraAttributes(['title' => 'Manager Approved Lists'])
                ->modifyQueryUsing(fn(Builder $query) => $query->where('manager_status', '1')->orderBy('id', 'desc')),
            'HR' => Tab::make()
                ->icon('heroicon-m-check-circle')
                ->extraAttributes(['title' => 'HR Approved Lists'])
                ->modifyQueryUsing(fn(Builder $query) => $query->where('hr_status', '1')->orderBy('id', 'desc')),
            'Admin' => Tab::make()
                ->icon('heroicon-m-check-circle')
                ->extraAttributes(['title' => 'Admin Approved Lists'])
                ->modifyQueryUsing(fn(Builder $query) => $query->where('admin_status', '1')->orderBy('id', 'desc')),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
