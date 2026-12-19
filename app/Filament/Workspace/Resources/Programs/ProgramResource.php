<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Programs;

use App\Enums\ProgramStatus;
use App\Filament\Workspace\Resources\Programs\Pages\CreateProgram;
use App\Filament\Workspace\Resources\Programs\Pages\EditProgram;
use App\Filament\Workspace\Resources\Programs\Pages\ListPrograms;
use App\Filament\Workspace\Resources\Programs\Pages\ManageProgramGrades;
use App\Filament\Workspace\Resources\Programs\Pages\ViewProgram;
use App\Filament\Workspace\Resources\Programs\Schemas\ProgramForm;
use App\Filament\Workspace\Resources\Programs\Schemas\ProgramInfolist;
use App\Filament\Workspace\Resources\Programs\Tables\ProgramsTable;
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

    public static function form(Schema $schema): Schema
    {
        return ProgramForm::configure($schema);
    }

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

    public static function canEdit(Model $record): bool
    {
        return $record->status !== ProgramStatus::Approved;
    }

    public static function canDelete(Model $record): bool
    {
        return $record->status === ProgramStatus::Draft;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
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
            'create' => CreateProgram::route('/create'),
            'view' => ViewProgram::route('/{record}'),
            'edit' => EditProgram::route('/{record}/edit'),
            'grades' => ManageProgramGrades::route('/{record}/grades'),
        ];
    }
}
