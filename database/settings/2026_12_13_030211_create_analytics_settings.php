<?php

declare(strict_types=1);

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('analytics.measurement_id');
        $this->migrator->add('analytics.property_id');
        $this->migrator->addEncrypted('analytics.service_account_credentials');
        $this->migrator->add('analytics.cache_duration', 1440);
    }
};
