<?php

namespace App\Filament\Resources\Holidays\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class HolidayForm
{
    public static function configure(Schema $schema): Schema
    {

        $calculateDays = function (Get $get, Set $set): void {
            $start = $get('start_date');
            $end = $get('end_date');
            $notice_date = $get('notice_date');

            // dd($start);

            if ($start && $end) {
                $startDate = Carbon::parse($start);
                $endDate = Carbon::parse($end);

                // dd($startDate);
                // dd($startDate->toArray());

                $days = $startDate->diffInDays($endDate) + 1;
                $set('days', (int) $days);

                $noticeDate = $startDate->copy()->subDays(7)->toDateString();
                // dd($noticeDate);
                $set('notice_date', $noticeDate);
            } else {
                $set('days', 0);
                $set('notice_date', null);
            }
        };

        return $schema
            ->components([
                TextInput::make('name')
                    ->columnSpanFull()
                    ->required(),
                // TextInput::make('comment'),
                RichEditor::make('comment')
                    ->columnSpanFull()
                    ->label('Description'),
                DatePicker::make('start_date')
                    ->required()
                    ->live()
                    ->afterStateUpdated($calculateDays),
                DatePicker::make('end_date')
                    ->required()
                    ->live()
                    ->minDate(fn(Get $get) => $get('start_date'))
                    ->afterStateUpdated($calculateDays),
                TextInput::make('days')
                    ->required()
                    ->readOnly(),
                DatePicker::make('notice_date')
                    ->required()
                    ->readOnly(),
                FileUpload::make('document')
                    ->image()
                    ->imageEditor()
                    ->panelLayout('grid')
                    ->openable()
                    ->downloadable()
                    ->acceptedFileTypes([
                        'application/pdf',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ]),
                Select::make('status')
                    ->required()
                    ->options([
                        0 => 'Pending',
                        1 => 'Approved',
                        2 => 'Rejected',
                    ]),
            ]);
    }
}
