<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

final class NotificationSettings extends Settings
{
    public bool $period_published;

    public bool $registration_submitted;

    public bool $registration_reviewed;

    public bool $program_submitted;

    public bool $program_reviewed;

    public bool $announcement_published;

    public bool $content_published;

    public bool $backup_completed;

    public bool $backup_failed;

    public int $retention_days;

    public static function group(): string
    {
        return 'notification';
    }
}
