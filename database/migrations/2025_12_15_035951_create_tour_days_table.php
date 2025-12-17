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
    Schema::create('tour_days', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tour_program_id')->constrained()->cascadeOnDelete();
        $table->integer('day_number');
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('meals')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_days');
    }
};
