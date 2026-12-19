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

    public bool $news_published;

    public bool $document_published;

    public bool $gallery_published;

    public bool $page_published;

    public bool $partner_published;

    public int $retention_days;

    public static function group(): string
    {
        return 'notification';
    }
}
