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
    Schema::table('tour_programs', function (Blueprint $table) {
        // Lưu mảng các phương tiện ["Bus", "Flight"] nên dùng kiểu JSON
        $table->json('transport')->nullable()->after('price');
    });
}

public function down(): void
{
    Schema::table('tour_programs', function (Blueprint $table) {
        $table->dropColumn('transport');
    });
}
};
