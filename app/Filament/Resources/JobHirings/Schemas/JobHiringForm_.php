<?php

namespace App\Filament\Resources\JobHirings\Schemas;

use App\Models\JobHiring;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class JobHiringForms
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
                        Select::make('reporting_to_user_id')
                            ->label('Reporting Person')
                            ->relationship(
                                'reportingUser',
                                'name',
                                modifyQueryUsing: fn(Builder $query) => $query->where('status', true)->orderBy('name', 'asc')
                            )
                            ->preload()
                            ->required()
                            ->searchable(),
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
                        Select::make('replaced_employee_id')
                            ->label('Replaced Employee')
                            ->visible(fn(Get $get): bool => $get('hiring_reason') == 'replacement')
                            ->relationship(
                                'replacedEmployee',
                                'name',
                                modifyQueryUsing: fn(Builder $query) => $query->where('status', true)->orderBy('name', 'asc')
                            )
                            ->preload()
                            ->searchable(),
                        DatePicker::make('last_working_day')
                            ->visible(fn(Get $get): bool => $get('hiring_reason') == 'replacement')
                            ->label('Last Working Day (Current Employee)'),
                        DatePicker::make('target_joining_date')
                            ->label('Target Joining Date (New Employee)'),
                        Select::make('employment_type')
                            ->options([
                                'full_time' => 'Full Time',
                                'part_time' => 'Part Time',
                                'contract' => 'Contract',
                                'intern' => 'Intern',
                            ])
                            ->required()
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
                        TextInput::make('headcount')
                            ->label('Vacancy')
                            ->required()
                            ->numeric()
                            ->minValue(1)
                            ->default(1),
                        TextInput::make('headcount_filled')
                            ->label('Hired')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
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
                        Select::make('created_by_type')
                            ->label('Type (created by)')
                            ->options([
                                'manager' => 'Manager',
                                'hr' => 'HR',
                            ])
                            ->required(),

                        Select::make('posting_platforms')
                            ->multiple()
                            ->options([
                                'facebook' => 'Facebook',
                                'linkedin' => 'LinkedIn',
                                'bdjobs' => 'Bd Jobs',
                                'instagram' => 'Instagram',
                                'others' => 'Others',
                            ]),

                        TextInput::make('status')
                            ->columnSpanFull()
                            ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                                '0' => 'Pending',
                                '1' => 'Approved',
                                '2' => 'On Hold',
                                '3' => 'Rejected',
                                '4' => 'Cancelled',
                                default => 'Pending',
                            })
                            ->disabled()
                            ->dehydrated(false),
                    ]),


                //
                // TextInput::make('created_by')
                //     ->required()
                //     ->numeric(),
                // TextInput::make('approved_by_manager')
                //     ->numeric(),
                // TextInput::make('approved_by_hr')
                //     ->required()
                //     ->numeric(),
                // TextInput::make('approved_by_admin')
                //     ->required()
                //     ->numeric(),

                //
                // TextInput::make('manager_status'),
                // TextInput::make('hr_status')
                //     ->required(),
                // TextInput::make('admin_status')
                //     ->required(),

                //
                // DateTimePicker::make('submitted_at'),
                // DateTimePicker::make('approved_at'),
                // DateTimePicker::make('closed_at'),
            ]);
    }
}
