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
            // Thêm cột image, cho phép null (không bắt buộc)
            $table->string('image')->nullable()->after('name');
        });
    }

    public function down(): void
    {
        Schema::table('tour_programs', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
