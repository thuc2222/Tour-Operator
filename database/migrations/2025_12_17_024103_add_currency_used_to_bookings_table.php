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
    Schema::table('bookings', function (Blueprint $table) {
        $table->string('currency_used', 3)->default('USD')->after('total_amount');
        $table->decimal('exchange_rate_used', 15, 4)->nullable()->after('currency_used'); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};
