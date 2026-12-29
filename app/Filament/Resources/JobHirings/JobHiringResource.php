<?php

namespace App\Filament\Resources\JobHirings;

use App\Filament\Resources\JobHirings\Pages\CreateJobHiring;
use App\Filament\Resources\JobHirings\Pages\EditJobHiring;
use App\Filament\Resources\JobHirings\Pages\ListJobHirings;
use App\Filament\Resources\JobHirings\Schemas\JobHiringForm;
use App\Filament\Resources\JobHirings\Tables\JobHiringsTable;
use App\Models\JobHiring;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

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
            'edit' => EditJobHiring::route('/{record}/edit'),
        ];
    }
}
