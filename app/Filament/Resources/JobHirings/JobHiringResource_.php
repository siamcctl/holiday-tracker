<?php

namespace App\Filament\Resources\JobHirings;

use BackedEnum;
use App\Models\JobHiring;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\JobHirings\Pages\EditJobHiring;
use App\Filament\Resources\JobHirings\Pages\ViewJobHiring;
use App\Filament\Resources\JobHirings\Pages\ListJobHirings;
use App\Filament\Resources\JobHirings\Pages\CreateJobHiring;
use App\Filament\Resources\JobHirings\Schemas\JobHiringForm;
use App\Filament\Resources\JobHirings\Tables\JobHiringsTable;

class JobHiringResources extends Resource
{
    protected static ?string $model = JobHiring::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JobHiringForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobHiringsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobHirings::route('/'),
            'create' => CreateJobHiring::route('/create'),
            'view' => ViewJobHiring::route('/{record}'),
            'edit' => EditJobHiring::route('/{record}/edit'),
        ];
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('branch.name'),
                TextEntry::make('department.name'),
                TextEntry::make('designation.name'),
                TextEntry::make('hiring_code'),
                TextEntry::make('title'),
                TextEntry::make('hiring_reason')
                    ->formatStateUsing(function ($state) {
                        if ($state == 'new_role') {
                            return 'New Role';
                        }
                        if ($state == 'replacement') {
                            return 'Replacement';
                        }
                        if ($state == 'expansion') {
                            return 'Expansion';
                        }
                    }),
                TextEntry::make('employment_type')
                    ->formatStateUsing(function ($state) {
                        return Str::headLine($state);
                    }),
                TextEntry::make('priority')
                    ->formatStateUsing(fn($state): string => Str::headLine($state ?? '')),
                TextEntry::make('justification')
                    ->columnSpanFull(),
                TextEntry::make('key_requirements_summary')
                    ->columnSpanFull(),
                TextEntry::make('target_joining_date'),
                TextEntry::make('headcount'),
                TextEntry::make('posting_platforms'),
                TextEntry::make('salary_min'),
                TextEntry::make('salary_max'),
                TextEntry::make('is_budgeted'),
                TextEntry::make('created_by_type'),
                TextEntry::make('created_by'),
                TextEntry::make('manager_status'),
                TextEntry::make('hr_status'),
                TextEntry::make('admin_status'),
                TextEntry::make('created_at'),
                TextEntry::make('updated_at'),
                TextEntry::make('managerPendingBy.name'),
                TextEntry::make('manager_pending_at'),
                TextEntry::make('managerApprovedBy.name'),
                TextEntry::make('manager_approved_at'),
                TextEntry::make('managerOnHoldBy.name'),
                TextEntry::make('manager_on_hold_at'),
                TextEntry::make('managerRejectedBy.name'),
                TextEntry::make('manager_rejected_at'),
                TextEntry::make('hrPendingBy.name'),
                TextEntry::make('hr_pending_at'),
                TextEntry::make('hrApprovedBy.name'),
                TextEntry::make('hr_approved_at'),
                TextEntry::make('hrOnHoldBy.name'),
                TextEntry::make('hr_on_hold_at'),
                TextEntry::make('hrRejectedBy.name'),
                TextEntry::make('hr_rejected_at'),
                TextEntry::make('adminPendingBy.name'),
                TextEntry::make('admin_pending_at'),
                TextEntry::make('adminApprovedBy.name'),
                TextEntry::make('admin_approved_at'),
                TextEntry::make('adminOnHoldBy.name'),
                TextEntry::make('admin_on_hold_at'),
                TextEntry::make('adminRejectedBy.name'),
                TextEntry::make('admin_rejected_at'),
            ]);
    }
}
