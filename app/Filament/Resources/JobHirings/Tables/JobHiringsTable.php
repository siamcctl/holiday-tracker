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
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

class JobHiringsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', direction: 'desc')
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
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('employment_type')
                    ->badge()
                    ->formatStateUsing(
                        fn($state): string => $state == 'full_time'
                            ? 'Full Time' : ($state == 'part_time' ? 'Part Time' : ($state == 'contract' ? 'Contract' : 'Intern'))
                    )
                    ->toggleable(isToggledHiddenByDefault: true)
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
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('target_joining_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('headcount')
                    ->label('Vacancy')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('posting_platforms')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('salary_min')
                    ->label('Salary (Min)')
                    // ->prefix('৳')
                    ->money('BDT', locale: 'en_BD', decimalPlaces: 0)
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('salary_max')
                    ->label('Salary (Max)')
                    // ->money('BDT', locale: 'bn_BD', decimalPlaces: 0)
                    ->money('BDT', locale: 'en_BD', decimalPlaces: 0)
                    ->sortable(),
                IconColumn::make('is_budgeted')
                    ->label('Budget ?')
                    ->boolean(),
                TextColumn::make('createdBy.name')
                    ->label('Who created ?')
                    ->sortable(),

                // TextColumn::make('manager.name')
                //     ->label('Manager (Approval)')
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('hr.name')
                //     ->label('HR (Approval)')
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('admin.name')
                //     ->label('Admin (Approval)')
                //     ->numeric()
                //     ->sortable(),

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
                SelectFilter::make('branch')
                    ->relationship('branch', 'name', modifyQueryUsing: fn(Builder $query) => $query->where('status', 1)->orderBy('name', 'asc'))
                    ->searchable()
                    ->preload(),
                SelectFilter::make('department')
                    ->relationship('department', 'name', modifyQueryUsing: fn(Builder $query) => $query->where('status', 1)->orderBy('name', 'asc'))
                    ->searchable()
                    ->preload(),
                SelectFilter::make('designation')
                    ->relationship('designation', 'name', modifyQueryUsing: fn(Builder $query) => $query->where('status', 1)->orderBy('name', 'asc'))
                    ->searchable()
                    ->preload(),
                SelectFilter::make('hiring_reason')
                    ->options([
                        'new_role' => 'New Role',
                        'replacement' => 'Replacement',
                        'expansion' => 'Expansion',
                    ]),
                SelectFilter::make('employment_type')
                    ->options([
                        'full_time' => 'Full Time',
                        'part_time' => 'Part Time',
                        'contract' => 'Contract',
                        'intern' => 'Intern',
                    ]),
                SelectFilter::make('priority')
                    ->options([
                        'normal' => 'Normal',
                        'high' => 'High',
                        'low' => 'Low',
                        'urgent' => 'Urgent',
                    ]),
                TernaryFilter::make('is_budgeted')
                    ->label('Is Budegeted?'),
                // Filter::make('is_budgeted')
                //     ->toggle()
                //     ->query(fn($query) => $query->where('is_budgeted', '1')),

                Filter::make('salary_range')
                    ->label('Salary Range')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('min_salary')
                            ->label('Minimum Salary')
                            ->numeric()
                            ->prefix('৳')
                            ->placeholder('e.g. 20000'),

                        TextInput::make('max_salary')
                            ->label('Maximum Salary')
                            ->numeric()
                            ->prefix('৳')
                            ->placeholder('e.g. 50000'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['min_salary'] ?? null),
                                fn(Builder $query): Builder => $query->where('salary_min', '>=', $data['min_salary']),
                            )
                            ->when(
                                filled($data['max_salary'] ?? null),
                                fn(Builder $query): Builder => $query->where('salary_max', '<=', $data['max_salary']),
                            );
                    }),

                SelectFilter::make('manager_status')
                    ->label('Manager (status)')
                    ->options([
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                    ]),
                SelectFilter::make('hr_status')
                    ->label('HR (status)')
                    ->options([
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                    ]),
                SelectFilter::make('admin_status')
                    ->label('Admin (status)')
                    ->options([
                        '0' => 'Pending',
                        '1' => 'Approved',
                        '2' => 'On Hold',
                        '3' => 'Rejected',
                    ]),

                Filter::make('created_at')
                    ->label('Created')
                    ->columns(2)
                    ->columnSpanFull()
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })


            ], layout: FiltersLayout::Modal)
            ->filtersFormColumns(3)
            ->filtersFormWidth(Width::SevenExtraLarge)
            ->filtersFormSchema(fn(array $filters): array => [
                $filters['branch'],
                $filters['department'],
                $filters['designation'],
                $filters['hiring_reason'],
                $filters['employment_type'],
                $filters['priority'],
                $filters['is_budgeted'],
                Section::make('Financial Filter')
                    ->description('Salary range wise filter')
                    ->schema([
                        $filters['salary_range'],
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Status Filter')
                    ->description('Status wise filter (Manager, HR, Admin)')
                    ->schema([
                        $filters['manager_status'],
                        $filters['hr_status'],
                        $filters['admin_status'],
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
                Section::make('Created Date Filter')
                    ->schema([
                        $filters['created_at'],
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
