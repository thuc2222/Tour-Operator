<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        // Thêm các key còn thiếu vào nhóm 'general'
        // Cú pháp: $this->migrator->add('tên_nhóm.tên_biến', 'giá_trị_mặc_định');
        
        $this->migrator->add('general.site_currency', 'VND');
        $this->migrator->add('general.currency_symbol', '₫');
        $this->migrator->add('general.date_format', 'd/m/Y');
    }

    public function down(): void
    {
        // Xóa đi nếu rollback
        $this->migrator->delete('general.site_currency');
        $this->migrator->delete('general.currency_symbol');
        $this->migrator->delete('general.date_format');
    }
};