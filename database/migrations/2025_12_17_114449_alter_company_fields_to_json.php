<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->json('name_json')->nullable()->after('name');
            $table->json('tagline_json')->nullable()->after('tagline');
            $table->json('address_json')->nullable()->after('address');
        });

        // Convert existing string data → JSON
        DB::table('companies')->get()->each(function ($company) {
            DB::table('companies')
                ->where('id', $company->id)
                ->update([
                    'name_json' => json_encode(['vi' => $company->name]),
                    'tagline_json' => $company->tagline
                        ? json_encode(['vi' => $company->tagline])
                        : null,
                    'address_json' => $company->address
                        ? json_encode(['vi' => $company->address])
                        : null,
                ]);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['name', 'tagline', 'address']);
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->renameColumn('name_json', 'name');
            $table->renameColumn('tagline_json', 'tagline');
            $table->renameColumn('address_json', 'address');
        });
    }
};
