<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Thêm các key ngân hàng (cho phép null ban đầu)
        $this->migrator->add('general.bank_name', null);
        $this->migrator->add('general.bank_account_number', null);
        $this->migrator->add('general.bank_account_holder', null);
        $this->migrator->add('general.bank_qr_image', null);
    }

    public function down(): void
    {
        $this->migrator->delete('general.bank_name');
        $this->migrator->delete('general.bank_account_number');
        $this->migrator->delete('general.bank_account_holder');
        $this->migrator->delete('general.bank_qr_image');
    }
};