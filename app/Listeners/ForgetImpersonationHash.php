<?php

declare(strict_types=1);

namespace App\Listeners;

use Illuminate\Support\Facades\Session;
use Lab404\Impersonate\Events\LeaveImpersonation;
use Lab404\Impersonate\Events\TakeImpersonation;

final class ForgetImpersonationHash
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
    public function handle(TakeImpersonation|LeaveImpersonation $event): void
    {
        Session::forget('password_hash_web');
    }
}
