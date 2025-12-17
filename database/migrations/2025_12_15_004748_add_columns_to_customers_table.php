<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Thông tin cá nhân
            $table->string('avatar')->nullable()->after('full_name');
            $table->date('dob')->nullable()->after('full_name'); // Ngày sinh
            $table->string('gender')->nullable()->after('dob'); // Giới tính
            $table->string('nationality')->default('Vietnam')->after('address'); // Quốc tịch

            // Giấy tờ tùy thân (Passport/CCCD)
            $table->string('identity_type')->default('passport')->after('nationality'); // Loại giấy tờ
            $table->string('identity_number')->nullable()->after('identity_type');
            $table->date('identity_issue_date')->nullable()->after('identity_number');
            $table->date('identity_expiry_date')->nullable()->after('identity_issue_date');
            $table->string('identity_image')->nullable()->after('identity_expiry_date'); // Ảnh chụp giấy tờ

            // CRM & Marketing
            $table->string('source')->default('direct')->after('identity_image'); // Nguồn (FB, Sale, Web...)
            $table->string('type')->default('standard')->after('source'); // Hạng (VIP, Standard...)
            $table->text('internal_notes')->nullable()->after('type'); // Ghi chú nội bộ
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'avatar', 'dob', 'gender', 'nationality',
                'identity_type', 'identity_number', 'identity_issue_date', 'identity_expiry_date', 'identity_image',
                'source', 'type', 'internal_notes'
            ]);
        });
    }
};
