<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

final class SeoSettings extends Settings
{
    public ?string $homepage_title = null;

    public ?string $title_suffix = null;

    public ?string $meta_description = null;

    public ?string $og_image = null;

    public array $verification = [];

    public static function group(): string
    {
        return 'seo';
    }
}
