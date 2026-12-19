<?php

declare(strict_types=1);

namespace App\Settings;

use App\Enums\BackupFrequency;
use App\Enums\BackupRetentionPeriod;
use App\Enums\BackupTimeOfDay;
use App\Enums\BackupType;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\EnumCast;

final class BackupSettings extends Settings
{
    public BackupFrequency $frequency;

    public BackupTimeOfDay $time_of_day;

    public BackupType $backup_type;

    public ?string $filename_prefix;

    public BackupRetentionPeriod $retention_period;

    public int $maximum_storage;

    public ?string $archive_password;

    public string $notification_email;

    public static function group(): string
    {
        return 'backup';
    }

    public static function casts(): array
    {
        return [
            'frequency' => EnumCast::class,
            'time_of_day' => EnumCast::class,
            'backup_type' => EnumCast::class,
            'retention_period' => EnumCast::class,
        ];
    }

    public static function encrypted(): array
    {
        return [
            'archive_password',
        ];
    }
}
