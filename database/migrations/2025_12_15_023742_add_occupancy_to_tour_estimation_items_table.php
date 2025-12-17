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
        Schema::table('tour_estimation_items', function (Blueprint $table) {
            // Mặc định là 1 (Vé, ăn...). Nếu là KS phòng đôi thì là 2, phòng 3 là 3.
            $table->integer('occupancy')->default(1)->after('quantity'); 
        });
    }

    public function down(): void
    {
        Schema::table('tour_estimation_items', function (Blueprint $table) {
            $table->dropColumn('occupancy');
        });
    }
};
