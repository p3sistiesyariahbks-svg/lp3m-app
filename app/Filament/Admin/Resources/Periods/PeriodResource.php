<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Periods;

use App\Filament\Admin\Resources\Periods\Pages\CreatePeriod;
use App\Filament\Admin\Resources\Periods\Pages\EditPeriod;
use App\Filament\Admin\Resources\Periods\Pages\ListPeriods;
use App\Filament\Admin\Resources\Periods\Schemas\PeriodForm;
use App\Filament\Admin\Resources\Periods\Tables\PeriodsTable;
use App\Filament\Admin\Resources\Periods\Widgets\PeriodStatsOverview;
use App\Models\Period;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

final class PeriodResource extends Resource
{
    protected static ?string $model = Period::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return PeriodForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PeriodsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PlacementsRelationManager::class,
        ];
    }

    public static function getWidgets(): array
    {
        return [
            PeriodStatsOverview::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPeriods::route('/'),
            'create' => CreatePeriod::route('/create'),
            'edit' => EditPeriod::route('/{record}/edit'),
        ];
    }
}
