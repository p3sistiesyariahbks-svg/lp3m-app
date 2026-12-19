<?php

declare(strict_types=1);

namespace App\Settings;

use App\Enums\SiteLanguage;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\EnumCast;

final class GeneralSettings extends Settings
{
    public string $site_name = 'Laravel';

    public ?string $company_office = null;

    public float $latitude = -2.5489;

    public float $longitude = 118.0149;

    public ?string $support_email = null;

    public ?string $support_phone = null;

    public ?string $footer_page = null;

    public ?string $site_logo = null;

    public ?string $favicon = null;

    public SiteLanguage $site_language = SiteLanguage::English;

    public string $timezone = 'UTC';

    public string $date_format = 'Y-m-d';

    public static function group(): string
    {
        return 'general';
    }

    public static function casts(): array
    {
        return [
            'site_language' => EnumCast::class,
        ];
    }
}
