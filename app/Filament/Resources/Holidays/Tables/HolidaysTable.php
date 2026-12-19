<?php

namespace App\Filament\Resources\Holidays\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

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
                //
            ])
            ->recordActions([
                EditAction::make()
                    ->iconButton(),
                DeleteAction::make()
                    ->iconButton()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
