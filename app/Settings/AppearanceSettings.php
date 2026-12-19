<?php

declare(strict_types=1);

namespace App\Settings;

use Caresome\FilamentAuthDesigner\Enums\MediaPosition;
use Filament\Enums\ThemeMode;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\EnumCast;

final class AppearanceSettings extends Settings
{
    public ThemeMode $default_theme = ThemeMode::System;

    public string $brand_color = '#6366F1';

    public int $items_per_page = 12;

    public MediaPosition $layout_style = MediaPosition::Cover;

    public ?string $media_path = null;

    public ?string $media_alt = null;

    public string $media_size = '50%';

    public int $blur = 8;

    public static function group(): string
    {
        return 'appearance';
    }

    public static function casts(): array
    {
        return [
            'default_theme' => EnumCast::class,
            'layout_style' => EnumCast::class,
        ];
    }
}
