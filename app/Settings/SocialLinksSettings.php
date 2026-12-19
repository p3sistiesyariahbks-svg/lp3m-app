<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

final class SocialLinksSettings extends Settings
{
    public ?string $facebook = null;

    public ?string $twitter = null;

    public ?string $instagram = null;

    public ?string $linkedin = null;

    public ?string $youtube = null;

    public ?string $github = null;

    public ?string $discord = null;

    public static function group(): string
    {
        return 'social_links';
    }
}
