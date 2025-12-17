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
        if (!Schema::hasColumn('tour_programs', 'included')) {
            $table->text('included')->nullable();
        }
        if (!Schema::hasColumn('tour_programs', 'excluded')) {
            $table->text('excluded')->nullable();
        }
    });

    Schema::table('tour_days', function (Blueprint $table) {
        if (!Schema::hasColumn('tour_days', 'image')) {
            $table->string('image')->nullable();
        }
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            //
        });
    }
};
