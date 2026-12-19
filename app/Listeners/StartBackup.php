<?php

declare(strict_types=1);

namespace App\Listeners;

use App\Models\Backup;
use Illuminate\Console\Events\CommandStarting;

final class StartBackup
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommandStarting $event): void
    {
        if ($event->command === 'backup:run') {
            Backup::query()->create();
        }
    }
}
