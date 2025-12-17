<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.invoice_prefix', 'INV-');
        $this->migrator->add('general.invoice_footer_text', 'Thank you for traveling with us!');
        $this->migrator->add('general.invoice_signature_image', null);
    }

    public function down(): void
    {
        $this->migrator->delete('general.invoice_prefix');
        $this->migrator->delete('general.invoice_footer_text');
        $this->migrator->delete('general.invoice_signature_image');
    }
};