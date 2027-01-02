<?php

namespace App\Filament\Resources\JobHirings\Schemas;

use App\Models\JobHiring;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class JobHiringForms1
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Job Location')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('branch_id')
                            ->label('Branch')
                            ->relationship(
                                'branch',
                                'name',
                                modifyQueryUsing: fn(Builder $query) => $query->where('status', true)->orderBy('name', 'asc')
                            )
                            ->preload()
                            ->required()
                            ->searchable(),
                        Select::make('department_id')
                            ->label('Department')
                            ->relationship(
                                'department',
                                'name',
                                modifyQueryUsing: fn(Builder $query) => $query->where('status', true)->orderBy('name', 'asc')
                            )
                            ->preload()
                            ->required()
                            ->searchable(),
                        Select::make('designation_id')
                            ->label('Designation')
                            ->relationship(
                                'designation',
                                'name',
                                modifyQueryUsing: fn(Builder $query) => $query->where('status', true)->orderBy('name', 'asc')
                            )
                            ->preload()
                            ->required()
                            ->searchable(),
                        TextInput::make('headcount')
                            ->label('Vacancy')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1),
                    ]),

                Section::make('Basic Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required(),
                        TextInput::make('hiring_code')
                            ->label('Job Code')
                            ->default(function () {
                                $latestJob = JobHiring::latest()->first();
                                $nextNumber = $latestJob ? (int) str_replace('JOB-', '', $latestJob->hiring_code) + 1 : 1;

                                return 'JOB-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
                            })
                            ->disabled()
                            ->dehydrated(false),
                        Select::make('hiring_reason')
                            ->label('Hiring Reason')
                            ->options([
                                'new_role' => 'New Role',
                                'replacement' => 'Replacement',
                                'expansion' => 'Expansion',
                            ])
                            ->live()
                            ->required(),
                        DatePicker::make('target_joining_date')
                            ->label('Target Joining Date (New Employee)'),
                        Select::make('employment_type')
                            ->options([
                                'full_time' => 'Full Time',
                                'part_time' => 'Part Time',
                                'contract' => 'Contract',
                                'intern' => 'Intern',
                            ])
                            ->required(),
                        Select::make('priority')
                            ->options([
                                'normal' => 'Normal',
                                'high' => 'High',
                                'low' => 'Low',
                                'urgent' => 'Urgent',
                            ])
                            ->required()
                            ->default('normal'),
                        Textarea::make('key_requirements_summary')
                            ->required()
                            ->rows(10)
                            ->columnSpanFull(),
                        Textarea::make('justification')
                            ->required()
                            ->rows(10)
                            ->columnSpanFull(),
                    ]),

                Section::make('Financial Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('salary_min')
                            ->label('Salary (Min)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        TextInput::make('salary_max')
                            ->label('Salary (Max)')
                            ->numeric()
                            ->minValue(0)
                            ->required(),
                        Toggle::make('is_budgeted')
                            ->label('Is Budgeted?')
                            ->inline(false),
                    ]),
                Section::make('Others Information')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        // Select::make('created_by_type')
                        //     ->label('Type (created by)')
                        //     ->options([
                        //         'manager' => 'Manager',
                        //         'hr' => 'HR',
                        //     ])
                        //     ->required(),

                        Select::make('manager_status')
                            ->label('Manager (status)')
                            ->options([
                                '0' => 'Pending',
                                '1' => 'Approved',
                                '2' => 'On Hold',
                                '3' => 'Rejected',
                            ])
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state == '1') {
                                    $set('approved_by_manager', auth()->id());
                                } else {
                                    $set('approved_by_manager', null);
                                }
                            })
                            ->disabled(function (?Model $record): bool {
                                $user = auth()->user();

                                // info($user->can('ManagerStatus:JobHiring'));
                                // info('Result: ' . ($user->can('ManagerStatus:JobHiring') ? 'TRUE' : 'FALSE'));

                                if (!$user->can('ManagerStatus:JobHiring')) {
                                    return true;
                                }

                                if (!$record) {
                                    return false;
                                }

                                if ($user->hasRole('super_admin')) {
                                    return false;
                                }

                                // Approved & Rejected (manager)
                                if ($record->approved_by_manager && $record->manager_status == 1) {
                                    return true;
                                }
                                if ($record->manager_status == 3) {
                                    return true;
                                }

                                return (int) $user->id !== (int) $record->created_by;
                            })
                            ->dehydrated(function (?Model $record): bool {
                                $user = auth()->user();

                                if (!$user->can('ManagerStatus:JobHiring')) {
                                    return false;
                                }

                                if (!$record || $user->hasRole('super_admin')) {
                                    return true;
                                }

                                // Approved & Rejected (manager)
                                if ($record->approved_by_manager && $record->manager_status == 1) {
                                    return false;
                                }
                                if ($record->manager_status == 3) {
                                    return false;
                                }

                                return (int) $user->id === $record->created_by;
                            }),
                        Select::make('hr_status')
                            ->label('HR (status)')
                            ->options([
                                '0' => 'Pending',
                                '1' => 'Approved',
                                '2' => 'On Hold',
                                '3' => 'Rejected',
                            ])
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state == '1') {
                                    $set('approved_by_hr', auth()->id());
                                } else {
                                    $set('approved_by_hr', null);
                                }
                            })
                            ->disabled(function (?Model $record): bool {
                                $user = auth()->user();

                                if (!$user->can('HrStatus:JobHiring')) {
                                    return true;
                                }

                                if (!$record) {
                                    return false;
                                }

                                if ($user->hasRole('super_admin')) {
                                    return false;
                                }

                                // Approved & Rejected (hr)
                                if ($record->approved_by_hr && $record->hr_status == 1) {
                                    return true;
                                }
                                if ($record->hr_status == 3) {
                                    return true;
                                }

                                // Approved (manager)
                                if ($record->manager_status == 1) {
                                    return false;
                                }

                                return (int) $user->id !== (int) $record->created_by;
                            })
                            ->dehydrated(function (?Model $record): bool {
                                $user = auth()->user();

                                if (!$user->can('HrStatus:JobHiring')) {
                                    return false;
                                }

                                if (!$record || $user->hasRole('super_admin')) {
                                    return true;
                                }

                                // Approved & Rejected (hr)
                                if ($record->approved_by_hr && $record->hr_status == 1) {
                                    return false;
                                }
                                if ($record->hr_status == 3) {
                                    return false;
                                }
                                // Approved (manager)
                                if ($record->manager_status == 1) {
                                    return true;
                                }

                                return (int) $user->id === $record->created_by;
                            }),
                        Select::make('admin_status')
                            ->label('Admin (status)')
                            ->options([
                                '0' => 'Pending',
                                '1' => 'Approved',
                                '2' => 'On Hold',
                                '3' => 'Rejected',
                            ])
                            ->default(0)
                            ->live()
                            ->afterStateUpdated(function (Set $set, $state): void {
                                if ($state == '1') {
                                    $set('approved_by_admin', auth()->id());
                                } else {
                                    $set('approved_by_admin', null);
                                }
                            })
                            ->disabled(function (?Model $record): bool {
                                $user = auth()->user();

                                // dd($user->can('AdminStatus:JobHiring') ? 'TRUE' : 'FALSE');

                                if (!$user->can('AdminStatus:JobHiring')) {
                                    return true;
                                }

                                if (!$record) {
                                    return false;
                                }

                                if ($user->hasRole('super_admin')) {
                                    return false;
                                }


                                // Approved & Rejected (hr)
                                if ($record->approved_by_admin && $record->admin_status == 1) {
                                    return true;
                                }
                                if ($record->admin_status == 3) {
                                    return true;
                                }
                                // Approved (manager)
                                if ($record->hr_status == 1) {
                                    return false;
                                }

                                return (int) $user->id !== (int) $record->created_by;
                            })
                            ->dehydrated(function (?Model $record): bool {
                                $user = auth()->user();

                                if (!$user->can('Admin:JobHiring')) {
                                    return true;
                                }

                                if (!$record || $user->hasRole('super_admin')) {
                                    return true;
                                }

                                // Approved & Rejected (hr)
                                if ($record->approved_by_admin && $record->admin_status == 1) {
                                    return false;
                                }
                                if ($record->admin_status == 3) {
                                    return false;
                                }
                                // Approved (manager)
                                if ($record->hr_status == 1) {
                                    return true;
                                }

                                return (int) $user->id === $record->created_by;
                            }),

                        Select::make('posting_platforms')
                            ->multiple()
                            ->options([
                                'facebook' => 'Facebook',
                                'linkedin' => 'LinkedIn',
                                'bdjobs' => 'Bd Jobs',
                                'instagram' => 'Instagram',
                                'others' => 'Others',
                            ]),

                    ]),



                Hidden::make('approved_by_manager'),
                // ->visible(false),
                Hidden::make('approved_by_hr'),
                // ->hidden(),
                Hidden::make('approved_by_admin'),
                // ->hidden(),

                //
                // DateTimePicker::make('submitted_at'),
                // DateTimePicker::make('approved_at'),
                // DateTimePicker::make('closed_at'),
            ]);
    }
}
