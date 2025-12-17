<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;
use Spatie\LaravelSettings\Exceptions\SettingAlreadyExists;

return new class extends SettingsMigration
{
    public function up(): void
    {
        try {
            $this->migrator->add('general.exchange_rates', []);
        } catch (SettingAlreadyExists) {
            // already exists → ignore
        }

        try {
            $this->migrator->add('general.site_currency', 'USD');
        } catch (SettingAlreadyExists) {
            // already exists → ignore
        }

        try {
            $this->migrator->add('general.currency_symbol', '$');
        } catch (SettingAlreadyExists) {
            // already exists → ignore
        }
    }
};
