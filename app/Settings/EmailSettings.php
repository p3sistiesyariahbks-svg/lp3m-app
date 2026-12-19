<?php

declare(strict_types=1);

namespace App\Settings;

use App\Enums\MailDriver;
use Spatie\LaravelSettings\Settings;
use Spatie\LaravelSettings\SettingsCasts\EnumCast;

final class EmailSettings extends Settings
{
    public MailDriver $mail_driver = MailDriver::Log;

    public ?string $postmark_api_key = null;

    public ?string $resend_api_key = null;

    public ?string $smtp_host = null;

    public ?int $smtp_port = 587;

    public ?string $smtp_username = null;

    public ?string $smtp_password = null;

    public ?string $from_email_address = null;

    public ?string $from_name = null;

    public static function group(): string
    {
        return 'email';
    }

    public static function casts(): array
    {
        return [
            'mail_driver' => EnumCast::class,
        ];
    }

    public static function encrypted(): array
    {
        return [
            'postmark_api_key',
            'resend_api_key',
            'smtp_password',
        ];
    }
}
