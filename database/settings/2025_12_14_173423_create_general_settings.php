<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.site_name', 'Tour Operator');
        $this->migrator->add('general.site_logo', null);
        $this->migrator->add('general.site_favicon', null);
        $this->migrator->add('general.site_timezone', 'Asia/Ho_Chi_Minh');
        $this->migrator->add('general.site_language', 'vi');
        
        $this->migrator->add('general.mail_host', 'smtp.mailtrap.io');
        $this->migrator->add('general.mail_port', 2525);
        $this->migrator->add('general.mail_username', null);
        $this->migrator->add('general.mail_password', null);
        $this->migrator->add('general.mail_encryption', 'tls');
        $this->migrator->add('general.mail_from_address', 'admin@example.com');

        $this->migrator->add('general.google_maps_key', null);
        $this->migrator->add('general.openai_api_key', null);
    }
};
