<?php

namespace App\Filament\Resources\JobHirings;

use BackedEnum;
use App\Models\JobHiring;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Illuminate\Support\HtmlString;
use Filament\Support\Icons\Heroicon;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use App\Filament\Resources\JobHirings\Pages\EditJobHiring;
use App\Filament\Resources\JobHirings\Pages\ViewJobHiring;
use App\Filament\Resources\JobHirings\Pages\ListJobHirings;
use App\Filament\Resources\JobHirings\Pages\CreateJobHiring;
use App\Filament\Resources\JobHirings\Schemas\JobHiringForm;
use App\Filament\Resources\JobHirings\Tables\JobHiringsTable;

class JobHiringResource extends Resource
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

    // public static function infolist(Schema $schema): Schema
    // {
    //     return $schema
    //         ->components([
    //             TextEntry::make('title'),
    //             TextEntry::make('branch.name'),
    //             TextEntry::make('department.name'),
    //             TextEntry::make('designation.name'),
    //             TextEntry::make('hiring_code'),
    //             TextEntry::make('title'),
    //             TextEntry::make('hiring_reason')
    //                 ->formatStateUsing(function ($state) {
    //                     if ($state == 'new_role') {
    //                         return 'New Role';
    //                     }
    //                     if ($state == 'replacement') {
    //                         return 'Replacement';
    //                     }
    //                     if ($state == 'expansion') {
    //                         return 'Expansion';
    //                     }
    //                 }),
    //             TextEntry::make('employment_type')
    //                 ->formatStateUsing(function ($state) {
    //                     return Str::headLine($state);
    //                 }),
    //             TextEntry::make('priority')
    //                 ->formatStateUsing(fn($state): string => Str::headLine($state ?? '')),
    //             TextEntry::make('justification')
    //                 ->columnSpanFull(),
    //             TextEntry::make('key_requirements_summary')
    //                 ->columnSpanFull(),
    //             TextEntry::make('target_joining_date'),
    //             TextEntry::make('headcount'),
    //             TextEntry::make('posting_platforms'),
    //             TextEntry::make('salary_min'),
    //             TextEntry::make('salary_max'),
    //             TextEntry::make('is_budgeted')
    //                 ->formatStateUsing(function ($state) {
    //                     return $state == 0 ? 'Yes' : 'No';
    //                 }),
    //             TextEntry::make('createdBy.name'),
    //             TextEntry::make('manager_status')
    //                 ->formatStateUsing(function ($state) {
    //                     return match ($state) {
    //                         '0' => 'Pending',
    //                         '1' => 'Approved',
    //                         '2' => 'On Hold',
    //                         '3' => 'Rejected',
    //                         default => 'Unknown',
    //                     };
    //                 }),
    //             TextEntry::make('hr_status')
    //                 ->formatStateUsing(function ($state) {
    //                     return match ($state) {
    //                         '0' => 'Pending',
    //                         '1' => 'Approved',
    //                         '2' => 'On Hold',
    //                         '3' => 'Rejected',
    //                         default => 'Unknown',
    //                     };
    //                 }),
    //             TextEntry::make('admin_status')
    //                 ->formatStateUsing(function ($state) {
    //                     return match ($state) {
    //                         '0' => 'Pending',
    //                         '1' => 'Approved',
    //                         '2' => 'On Hold',
    //                         '3' => 'Rejected',
    //                         default => 'Unknown',
    //                     };
    //                 }),
    //             TextEntry::make('created_at'),
    //             TextEntry::make('updated_at'),
    //             TextEntry::make('managerPendingBy.name'),
    //             TextEntry::make('manager_pending_at'),
    //             TextEntry::make('managerApprovedBy.name'),
    //             TextEntry::make('manager_approved_at'),
    //             TextEntry::make('managerOnHoldBy.name'),
    //             TextEntry::make('manager_on_hold_at'),
    //             TextEntry::make('managerRejectedBy.name'),
    //             TextEntry::make('manager_rejected_at'),
    //             TextEntry::make('hrPendingBy.name'),
    //             TextEntry::make('hr_pending_at'),
    //             TextEntry::make('hrApprovedBy.name'),
    //             TextEntry::make('hr_approved_at'),
    //             TextEntry::make('hrOnHoldBy.name'),
    //             TextEntry::make('hr_on_hold_at'),
    //             TextEntry::make('hrRejectedBy.name'),
    //             TextEntry::make('hr_rejected_at'),
    //             TextEntry::make('adminPendingBy.name'),
    //             TextEntry::make('admin_pending_at'),
    //             TextEntry::make('adminApprovedBy.name'),
    //             TextEntry::make('admin_approved_at'),
    //             TextEntry::make('adminOnHoldBy.name'),
    //             TextEntry::make('admin_on_hold_at'),
    //             TextEntry::make('adminRejectedBy.name'),
    //             TextEntry::make('admin_rejected_at'),
    //         ]);
    // }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Job Location')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('branch.name')
                            ->inlineLabel()
                            // ->prefix(': ')
                            ->prefix(new HtmlString(':&emsp;'))
                            ->label('Branch'),
                        TextEntry::make('department.name')
                            ->inlineLabel()
                            ->prefix(new HtmlString(':&emsp;'))
                            ->label('Department'),
                        TextEntry::make('designation.name')
                            ->inlineLabel()
                            ->prefix(new HtmlString(':&emsp;'))
                            ->label('Designation'),
                        TextEntry::make('headcount')
                            ->inlineLabel()
                            ->prefix(new HtmlString(':&emsp;'))
                            ->label('Vacancy'),
                    ]),
                Section::make('Basic Info')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('hiring_code')
                            ->label('Job Code')
                            ->badge(),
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
                            // ->formatStateUsing(function ($state) {
                            //     return Str::headLine($state);
                            // }),
                            ->badge()
                            ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                'full_time' => 'Full Time',
                                'part_time' => 'Part Time',
                                'contract' => 'Contract',
                                'intern' => 'Intern',
                                default => 'Unknown',
                            })
                            ->color(fn(mixed $state): string => match ((string) $state) {
                                'full_time' => 'warning',
                                'part_time' => 'success',
                                'contract' => 'info',
                                'intern' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('priority')
                            // ->formatStateUsing(fn($state): string => Str::headLine($state ?? '')),
                            ->badge()
                            ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                'normal' => 'Normal',
                                'high' => 'High',
                                'low' => 'Low',
                                'urgent' => 'Urgent',
                                default => 'Normal',
                            })
                            ->color(fn(mixed $state): string => match ((string) $state) {
                                'high' => 'warning',
                                'low' => 'success',
                                'normal' => 'info',
                                'urgent' => 'danger',
                                default => 'gray',
                            }),
                        TextEntry::make('target_joining_date')
                            ->dateTime('d M, Y'),
                        TextEntry::make('headcount'),
                        TextEntry::make('posting_platforms'),
                        TextEntry::make('salary_min')
                            ->numeric(decimalPlaces: 0)
                            ->suffix(' BDT'),
                        TextEntry::make('salary_max')
                            ->numeric(decimalPlaces: 0)
                            ->suffix(' BDT'),
                        TextEntry::make('is_budgeted')
                            ->label('Budget?')
                            ->badge()
                            ->formatStateUsing(function ($state) {
                                return $state == 0 ? 'Yes' : 'No';
                            })
                            ->color(fn(mixed $state): string => match ((string) $state) {
                                '0' => 'success',
                                '1' => 'danger'
                            }),
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('d M Y, h:i A'),
                    ]),

                Section::make('Description')
                    // ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Key Requirements')
                            ->schema([
                                TextEntry::make('key_requirements_summary')
                                    ->hiddenLabel(),
                            ]),
                        Section::make('Justification')
                            ->schema([
                                TextEntry::make('justification')
                                    ->hiddenLabel(),
                            ]),
                    ]),

                Section::make('Approval & Status Audit Trail')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Creator')
                            ->columnSpanFull()
                            ->schema([
                                TextEntry::make('createdBy.name')
                                    ->hiddenLabel(),
                            ]),

                        // Manager Audit
                        Section::make('Manager Stage')
                            ->columnSpan(1)
                            ->schema([
                                TextEntry::make('manager_status')
                                    ->label('Current Status')
                                    ->badge()
                                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'Pending',
                                        '1' => 'Approved',
                                        '2' => 'On Hold',
                                        '3' => 'Rejected',
                                        default => 'Unknown',
                                    })
                                    ->color(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'warning',
                                        '1' => 'success',
                                        '2' => 'info',
                                        '3' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('managerPendingBy.name')
                                    ->label('Pending By')
                                    ->visible(fn($record): bool => filled($record->manager_pending_by)),
                                TextEntry::make('manager_pending_at')
                                    ->label('Pending At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->manager_pending_at)),
                                TextEntry::make('managerOnHoldBy.name')
                                    ->label('On Hold By')
                                    ->visible(fn($record): bool => filled($record->manager_on_hold_by)),
                                TextEntry::make('manager_on_hold_at')
                                    ->label('On Hold At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->manager_on_hold_at)),
                                TextEntry::make('managerApprovedBy.name')
                                    ->label('Approved By')
                                    ->visible(fn($record): bool => filled($record->manager_approved_by)),
                                TextEntry::make('manager_approved_at')
                                    ->label('Approved At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->manager_approved_at)),
                                TextEntry::make('managerRejectedBy.name')
                                    ->label('Rejected By')
                                    ->visible(fn($record): bool => filled($record->manager_rejected_by)),
                                TextEntry::make('manager_rejected_at')
                                    ->label('Rejected At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->manager_rejected_at)),
                            ]),

                        // HR Audit
                        Section::make('HR Stage')
                            ->columnSpan(1)
                            ->schema([
                                TextEntry::make('hr_status')
                                    ->label('Current Status')
                                    ->badge()
                                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'Pending',
                                        '1' => 'Approved',
                                        '2' => 'On Hold',
                                        '3' => 'Rejected',
                                        default => 'Unknown',
                                    })
                                    ->color(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'warning',
                                        '1' => 'success',
                                        '2' => 'info',
                                        '3' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('hrPendingBy.name')
                                    ->label('Pending By')
                                    ->visible(fn($record): bool => filled($record->hr_pending_by)),
                                TextEntry::make('hr_pending_at')
                                    ->label('Pending At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->hr_pending_at)),
                                TextEntry::make('hrOnHoldBy.name')
                                    ->label('On Hold By')
                                    ->visible(fn($record): bool => filled($record->hr_on_hold_by)),
                                TextEntry::make('hr_on_hold_at')
                                    ->label('On Hold At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->hr_on_hold_at)),
                                TextEntry::make('hrApprovedBy.name')
                                    ->label('Approved By')
                                    ->visible(fn($record): bool => filled($record->hr_approved_by)),
                                TextEntry::make('hr_approved_at')
                                    ->label('Approved At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->hr_approved_at)),
                                TextEntry::make('hrRejectedBy.name')
                                    ->label('Rejected By')
                                    ->visible(fn($record): bool => filled($record->hr_rejected_by)),
                                TextEntry::make('hr_rejected_at')
                                    ->label('Rejected At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->hr_rejected_at)),
                            ]),

                        // Admin Audit
                        Section::make('Admin Stage')
                            ->columnSpan(1)
                            ->schema([
                                TextEntry::make('admin_status')
                                    ->label('Current Status')
                                    ->badge()
                                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'Pending',
                                        '1' => 'Approved',
                                        '2' => 'On Hold',
                                        '3' => 'Rejected',
                                        default => 'Unknown',
                                    })
                                    ->color(fn(mixed $state): string => match ((string) $state) {
                                        '0' => 'warning',
                                        '1' => 'success',
                                        '2' => 'info',
                                        '3' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('adminPendingBy.name')
                                    ->label('Pending By')
                                    ->visible(fn($record): bool => filled($record->admin_pending_by)),
                                TextEntry::make('admin_pending_at')
                                    ->label('Pending At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->admin_pending_at)),
                                TextEntry::make('adminOnHoldBy.name')
                                    ->label('On Hold By')
                                    ->visible(fn($record): bool => filled($record->admin_on_hold_by)),
                                TextEntry::make('admin_on_hold_at')
                                    ->label('On Hold At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->admin_on_hold_at)),
                                TextEntry::make('adminApprovedBy.name')
                                    ->label('Approved By')
                                    ->visible(fn($record): bool => filled($record->admin_approved_by)),
                                TextEntry::make('admin_approved_at')
                                    ->label('Approved At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->admin_approved_at)),
                                TextEntry::make('adminRejectedBy.name')
                                    ->label('Rejected By')
                                    ->visible(fn($record): bool => filled($record->admin_rejected_by)),
                                TextEntry::make('admin_rejected_at')
                                    ->label('Rejected At')
                                    ->dateTime('d M Y, h:i A')
                                    ->visible(fn($record): bool => filled($record->admin_rejected_at)),
                            ]),
                    ]),
            ]);
    }
}
