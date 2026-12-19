<?php

declare(strict_types=1);

namespace App\Filament\Workspace\Widgets;

use App\Filament\Workspace\Resources\Programs\ProgramResource;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;

final class WelcomeWidget extends StatsOverviewWidget implements HasActions
{
    use InteractsWithActions;

    protected static ?bool $isLazyLoaded = false;

    protected ?string $pollingInterval = null;

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Flex::make([
                            ImageEntry::make('avatar')
                                ->hiddenLabel()
                                ->state(fn (): string => filament()->getUserAvatarUrl(
                                    filament()->auth()->user())
                                )
                                ->circular()
                                ->imageSize(48)
                                ->grow(false),
                            Group::make([
                                TextEntry::make('greeting')
                                    ->hiddenLabel()
                                    ->state(fn (): string => 'Welcome, '.filament()->getUserName(filament()->auth()->user()).'!')
                                    ->size(TextSize::Large)
                                    ->weight(FontWeight::Bold),
                                TextEntry::make('today')
                                    ->hiddenLabel()
                                    ->state(fn (): string => now()->translatedFormat('l, F j, Y'))
                                    ->color('gray'),
                            ])
                                ->gap(false),
                            Actions::make([
                                Action::make('newProgram')
                                    ->label('New Program')
                                    ->icon(Heroicon::Plus)
                                    ->url(fn (): string => ProgramResource::getUrl('create')),
                            ])
                                ->grow(false),
                        ])
                            ->verticallyAlignCenter(),
                    ]),
            ]);
    }
}
