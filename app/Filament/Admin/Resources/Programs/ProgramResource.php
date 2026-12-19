<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Programs;

use App\Enums\ProgramStatus;
use App\Filament\Admin\Resources\Programs\Pages\ListPrograms;
use App\Filament\Admin\Resources\Programs\Pages\ManageProgramGrades;
use App\Filament\Admin\Resources\Programs\Pages\ViewProgram;
use App\Filament\Admin\Resources\Programs\Schemas\ProgramInfolist;
use App\Filament\Admin\Resources\Programs\Tables\ProgramsTable;
use App\Models\Program;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $recordTitleAttribute = 'id';

    public static function infolist(Schema $schema): Schema
    {
        return ProgramInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProgramsTable::configure($table);
    }

    public static function canView(Model $record): bool
    {
        return $record->status !== ProgramStatus::Draft;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user',
            ]);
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
            'index' => ListPrograms::route('/'),
            'view' => ViewProgram::route('/{record}'),
            'grades' => ManageProgramGrades::route('/{record}/grades'),
        ];
    }
}
