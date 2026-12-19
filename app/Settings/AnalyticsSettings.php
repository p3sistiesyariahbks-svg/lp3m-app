<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

final class AnalyticsSettings extends Settings
{
    public ?string $measurement_id = null;

    public ?string $property_id = null;

    public ?string $service_account_credentials = null;

    public int $cache_duration = 1440;

    public static function group(): string
    {
        return 'analytics';
    }

    public static function encrypted(): array
    {
        return [
            'service_account_credentials',
        ];
    }
}
