<?php

namespace App\Filament\Resources\JobHirings\Tables;

use App\Models\User;
use App\Models\Branch;
use App\Models\Department;
use Filament\Tables\Table;
use App\Models\Designation;
use Illuminate\Support\Str;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;

class JobHiringsTables
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->numeric()
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('branch_id')
                    ->label('Branch')
                    ->formatStateUsing(function ($state): string {
                        $branch = Branch::findOrFail($state);
                        return $branch->name;
                    })
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('department_id')
                    ->formatStateUsing(fn($state): string => Department::findOrFail($state)->name)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('designation.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('reportingUser.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('replacedEmployee.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('hiring_code')
                    ->searchable(),
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('hiring_reason')
                    ->badge()
                    ->formatStateUsing(function ($state): string {
                        if ($state == 'new_role') {
                            return 'New Role';
                        } elseif ($state == 'replacement') {
                            return 'Replacment';
                        } else {
                            return 'Expansion';
                        }
                    })
                    ->searchable(),
                TextColumn::make('employment_type')
                    ->badge()
                    ->formatStateUsing(
                        fn($state): string => $state == 'full_time'
                            ? 'Full Time' : ($state == 'part_time' ? 'Part Time' : ($state == 'contract' ? 'Contract' : 'Intern'))
                    )
                    ->searchable(),
                TextColumn::make('priority')
                    ->badge()
                    ->formatStateUsing(fn($state): string => Str::headLine($state ?? ''))
                    ->color(fn($state): string =>  match ($state) {
                        'low' => 'gray',
                        'normal' => 'info',
                        'high' => 'warning',
                        'urgent' => 'danger',
                        default => 'gray'
                    })
                    ->searchable(),
                TextColumn::make('target_joining_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('last_working_day')
                    ->label('Last Day (Current Emp)')
                    ->date()
                    ->sortable(),
                TextColumn::make('headcount')
                    ->label('Vacancy')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('headcount_filled')
                    ->label('Hired')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('salary_min')
                    ->label('Salary (Min)')
                    // ->prefix('৳')
                    ->money('BDT', locale: 'en_BD', decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('salary_max')
                    ->label('Salary (Max)')
                    // ->money('BDT', locale: 'bn_BD', decimalPlaces: 0)
                    ->money('BDT', locale: 'en_BD', decimalPlaces: 0)
                    ->sortable(),
                IconColumn::make('is_budgeted')
                    ->label('Budget ?')
                    ->boolean(),
                TextColumn::make('created_by_type')
                    ->label('Type (created by)')
                    ->badge()
                    ->formatStateUsing(fn($state) => Str::headLine($state))
                    ->color('gray')
                    ->searchable(),
                TextColumn::make('createdBy.name')
                    ->label('Who created ?')
                    ->sortable(),
                TextColumn::make('manager.name')
                    ->label('Manager (Approval)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('hr.name')
                    ->label('HR (Approval)')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('admin.name')
                    ->label('Admin (Approval)')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('manager_status')
                    ->badge()
                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                        default => 'Unknown',
                    })
                    ->color(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'warning',   // Pending 
                        '1' => 'success',   // Approved 
                        '2' => 'info',      // On Hold 
                        '3' => 'danger',    // Rejected 
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('hr_status')
                    ->badge()
                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                        default => 'Unknown',
                    })
                    ->color(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'warning',   // Pending 
                        '1' => 'success',   // Approved 
                        '2' => 'info',      // On Hold 
                        '3' => 'danger',    // Rejected 
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('admin_status')
                    ->badge()
                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                        default => 'Unknown',
                    })
                    ->color(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'warning',   // Pending 
                        '1' => 'success',   // Approved 
                        '2' => 'info',      // On Hold 
                        '3' => 'danger',    // Rejected 
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                        '4' => 'Cancelled',
                        default => 'Unknown',
                    })
                    ->color(fn(mixed $state): string => match ((string) $state) {
                        '0' => 'warning',   // Pending 
                        '1' => 'success',   // Approved 
                        '2' => 'info',      // On Hold 
                        '3' => 'danger',    // Rejected 
                        '4' => 'gray',      // Cancelled 
                        default => 'gray',
                    })
                    ->searchable(),

                // TextColumn::make('submitted_at')
                //     ->dateTime()
                //     ->sortable(),
                // TextColumn::make('approved_at')
                //     ->dateTime()
                //     ->sortable(),
                // TextColumn::make('closed_at')
                //     ->dateTime()
                //     ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
