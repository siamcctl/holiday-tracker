<?php

namespace App\Filament\Resources\Holidays\Tables;

use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class HolidaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            // ->reorderable('sort')
            ->columns([
                TextColumn::make('sl_no')
                    ->label('SL No')
                    ->rowIndex()
                    ->toggleable(),
                TextColumn::make('id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->label('Holiday Name')
                    ->searchable(),
                // ->description(fn($record) => $record->comment),
                TextColumn::make('start_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('days')
                    ->badge()
                    ->numeric()
                    ->sortable(),
                TextColumn::make('notice_date')
                    ->date()
                    ->sortable(),
                ImageColumn::make('document')
                    ->searchable(),
                TextColumn::make('status')
                    ->formatStateUsing(function ($state) {
                        if ($state == 0) {
                            return 'Pending';
                        } else if ($state ==  1) {
                            return 'Approved';
                        } else {
                            return 'Rejected';
                        }
                    })
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        1 => 'success',
                        2 => 'danger',
                        default => 'warning'
                    })
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Approved By')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('created_at')
                    ->form([
                        DatePicker::make('created_from'),
                        DatePicker::make('created_until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('start_date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('end_date', '<=', $date),
                            );
                    }),
                SelectFilter::make('status')
                    ->options([
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Rejected',
                    ])

            ])
            ->recordActions([
                EditAction::make()
                    ->iconButton(),
                // DeleteAction::make()
                //     ->iconButton()
            ])
            ->toolbarActions([
                // BulkActionGroup::make([
                //     DeleteBulkAction::make(),
                // ]),

                BulkAction::make('pending')
                    ->button()
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {

                        // $approvedRecords = $records->filter(function (Model $record) {
                        //     return $record->status == 1;
                        // });

                        // // $records->update(['status', 1]);     // error
                        // // $records->toQuery()->update(['status' => 0]);   // working
                        // // $records->each->update(['status' => 0]);    // working

                        // $approvedRecords->each->update(['status' => 0]);
                        $records->each->update(['status' => 0]);
                    })
                    ->successNotificationTitle('Approved successfully!!')
                    ->deselectRecordsAfterCompletion(),
                BulkAction::make('approve')
                    ->button()
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {

                        // $records = $records->filter(function (Model $record) {
                        //     return $record->status == 0;
                        // });

                        // $pendingRecords->each->update(['status' => 1]);
                        $records->each->update(['status' => 1]);
                    })
                    ->successNotificationTitle('Approved successfully!!')
                    ->deselectRecordsAfterCompletion(),
                BulkAction::make('rejected')
                    ->button()
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(function (Collection $records) {

                        // $pendingRecords = $records->filter(function (Model $record) {
                        //     return $record->status == 0;
                        // });

                        // $pendingRecords->each->update(['status' => 2]);
                        $records->each->update(['status' => 2]);
                    })
                    ->successNotificationTitle('Approved successfully!!')
                    ->deselectRecordsAfterCompletion(),
            ]);
        // ->checkIfRecordIsSelectableUsing(
        //     // fn(Model $record): bool => $record->status != 2,     // (only = Rejected)
        //     fn(Model $record): bool => $record->status == 0,
        // );
    }
}
