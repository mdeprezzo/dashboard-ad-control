<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('facebook.username', '');
        $this->migrator->add('facebook.password', '');
        $this->migrator->add('facebook.status', false);
    }
};
