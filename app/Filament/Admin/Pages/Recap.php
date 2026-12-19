<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\ProgramType;
use App\Enums\RegionLevel;
use App\Enums\RoleType;
use App\Enums\Semester;
use App\Filament\Admin\Widgets\OutputStatsOverview;
use App\Filament\Admin\Widgets\ProgramTypesTable;
use App\Filament\Admin\Widgets\StudyProgramsTable;
use App\Models\Program;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

final class Recap extends BaseDashboard
{
    use HasFiltersForm;

    protected static string $routePath = 'recap';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $title = 'Recap';

    public static function canAccess(): bool
    {
        return auth()->user()->hasAnyRole([
            RoleType::SuperAdmin,
            RoleType::Admin,
        ]);
    }

    public function getColumns(): int|array
    {
        return 1;
    }

    public function persistsFiltersInSession(): bool
    {
        return false;
    }

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        Select::make('academic_year')
                            ->nullable()
                            ->options(fn (): array => Program::query()
                                ->whereNotNull('academic_year')
                                ->distinct()
                                ->orderByDesc('academic_year')
                                ->pluck('academic_year', 'academic_year')
                                ->all()
                            )
                            ->validationAttribute('academic year')
                            ->label('Academic Year')
                            ->native(false)
                            ->searchable()
                            ->preload(),
                        Select::make('semester')
                            ->nullable()
                            ->string()
                            ->enum(Semester::class)
                            ->options(Semester::class)
                            ->native(false)
                            ->validationAttribute('semester')
                            ->label('Semester'),
                        Select::make('location_level')
                            ->nullable()
                            ->string()
                            ->enum(RegionLevel::class)
                            ->options(RegionLevel::class)
                            ->native(false)
                            ->validationAttribute('level')
                            ->label('Level'),
                        Select::make('program_type')
                            ->nullable()
                            ->string()
                            ->enum(ProgramType::class)
                            ->options(ProgramType::class)
                            ->native(false)
                            ->validationAttribute('program type')
                            ->label('Program Type'),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }

    public function getWidgets(): array
    {
        return [
            OutputStatsOverview::class,
            ProgramTypesTable::class,
            StudyProgramsTable::class,
        ];
    }
}
