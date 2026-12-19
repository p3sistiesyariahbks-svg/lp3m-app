<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('notification.period_published', true);
        $this->migrator->add('notification.registration_submitted', true);
        $this->migrator->add('notification.registration_reviewed', true);
        $this->migrator->add('notification.program_submitted', true);
        $this->migrator->add('notification.program_reviewed', true);
        $this->migrator->add('notification.announcement_published', false);
        $this->migrator->add('notification.news_published', false);
        $this->migrator->add('notification.document_published', false);
        $this->migrator->add('notification.gallery_published', false);
        $this->migrator->add('notification.page_published', false);
        $this->migrator->add('notification.partner_published', false);
        $this->migrator->add('notification.retention_days', 90);
    }
};
