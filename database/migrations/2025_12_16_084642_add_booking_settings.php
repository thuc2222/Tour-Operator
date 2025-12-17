<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Thêm các cài đặt Booking với giá trị mặc định
        $this->migrator->add('general.booking_prefix', 'BK-');
        $this->migrator->add('general.booking_hold_time', 24); // 24 giờ
        $this->migrator->add('general.default_deposit_percent', 50); // 50%
        $this->migrator->add('general.tax_percent', 0); // 0%
    }

    public function down(): void
    {
        $this->migrator->delete('general.booking_prefix');
        $this->migrator->delete('general.booking_hold_time');
        $this->migrator->delete('general.default_deposit_percent');
        $this->migrator->delete('general.tax_percent');
    }
};