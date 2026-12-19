<?php

declare(strict_types=1);

use App\Enums\BackupFrequency;
use App\Enums\BackupRetentionPeriod;
use App\Enums\BackupTimeOfDay;
use App\Enums\BackupType;
use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('backup.frequency', BackupFrequency::Daily);
        $this->migrator->add('backup.time_of_day', BackupTimeOfDay::OneAm);
        $this->migrator->add('backup.backup_type', BackupType::DatabaseOnly);
        $this->migrator->add('backup.filename_prefix');
        $this->migrator->add('backup.retention_period', BackupRetentionPeriod::ThirtyDays);
        $this->migrator->add('backup.maximum_storage', 5000);
        $this->migrator->addEncrypted('backup.archive_password');
        $this->migrator->add('backup.notification_email', 'hello@example.com');
    }
};
