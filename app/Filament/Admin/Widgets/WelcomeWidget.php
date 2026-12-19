<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Widgets\StatsOverviewWidget;

final class WelcomeWidget extends StatsOverviewWidget
{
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
                        ])
                            ->verticallyAlignCenter(),
                    ]),
            ]);
    }
}
