<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MailDriver: string implements HasLabel
{
    case Smtp = 'smtp';
    case Postmark = 'postmark';
    case Resend = 'resend';
    case Log = 'log';

    public function getLabel(): string
    {
        return match ($this) {
            self::Smtp => 'SMTP',
            self::Resend => 'Resend',
            self::Postmark => 'Postmark',
            self::Log => 'Log',
        };
    }
}
