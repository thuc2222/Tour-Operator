<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Thêm các key social (cho phép null)
        $this->migrator->add('general.social_facebook', null);
        $this->migrator->add('general.social_instagram', null);
        $this->migrator->add('general.social_tiktok', null);
        $this->migrator->add('general.social_tripadvisor', null);
        $this->migrator->add('general.contact_zalo', null);
        $this->migrator->add('general.contact_whatsapp', null);
    }

    public function down(): void
    {
        $this->migrator->delete('general.social_facebook');
        $this->migrator->delete('general.social_instagram');
        $this->migrator->delete('general.social_tiktok');
        $this->migrator->delete('general.social_tripadvisor');
        $this->migrator->delete('general.contact_zalo');
        $this->migrator->delete('general.contact_whatsapp');
    }
};