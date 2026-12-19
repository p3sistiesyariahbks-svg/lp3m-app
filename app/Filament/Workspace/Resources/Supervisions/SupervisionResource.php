<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Resources\Supervisions;

use App\Enums\ProgramStatus;
use App\Enums\RoleType;
use App\Filament\Workspace\Resources\Supervisions\Pages\ListSupervisions;
use App\Filament\Workspace\Resources\Supervisions\Pages\ManageSupervisionGrades;
use App\Filament\Workspace\Resources\Supervisions\Pages\ViewSupervision;
use App\Filament\Workspace\Resources\Supervisions\Schemas\SupervisionInfolist;
use App\Filament\Workspace\Resources\Supervisions\Tables\SupervisionsTable;
use App\Models\Program;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

final class SupervisionResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'id';

    protected static ?string $modelLabel = 'Supervision';

    public static function infolist(Schema $schema): Schema
    {
        return SupervisionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SupervisionsTable::configure($table);
    }

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
            RoleType::Supervisor,
        ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user',
            ])
            ->whereRelation('registration.placement', 'supervisor_id', auth()->id())
            ->whereNot('status', ProgramStatus::Draft);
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
            'index' => ListSupervisions::route('/'),
            'view' => ViewSupervision::route('/{record}'),
            'grades' => ManageSupervisionGrades::route('/{record}/grades'),
        ];
    }
}
