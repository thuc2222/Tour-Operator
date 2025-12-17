<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;
use App\Models\City;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        // 1. VIETNAM
        // Sử dụng firstOrCreate: Tìm theo 'code', nếu chưa có thì tạo mới với dữ liệu ở mảng thứ 2
        $vietnam = Country::firstOrCreate(
            ['code' => 'VNM'], 
            ['name' => 'Vietnam', 'is_international' => false]
        );
        
        // Tạo thành phố cho Vietnam (nếu chưa có)
        City::firstOrCreate(['country_id' => $vietnam->id, 'name' => 'Hanoi']);
        City::firstOrCreate(['country_id' => $vietnam->id, 'name' => 'Ho Chi Minh City']);
        City::firstOrCreate(['country_id' => $vietnam->id, 'name' => 'Da Nang']);
        City::firstOrCreate(['country_id' => $vietnam->id, 'name' => 'Nha Trang']);
        City::firstOrCreate(['country_id' => $vietnam->id, 'name' => 'Ha Long']);


        // 2. THAILAND
        $thailand = Country::firstOrCreate(
            ['code' => 'THA'], 
            ['name' => 'Thailand', 'is_international' => true]
        );

        City::firstOrCreate(['country_id' => $thailand->id, 'name' => 'Bangkok']);
        City::firstOrCreate(['country_id' => $thailand->id, 'name' => 'Phuket']);
        City::firstOrCreate(['country_id' => $thailand->id, 'name' => 'Chiang Mai']);


        // 3. SINGAPORE
        $singapore = Country::firstOrCreate(
            ['code' => 'SGP'], 
            ['name' => 'Singapore', 'is_international' => true]
        );
        
        City::firstOrCreate(['country_id' => $singapore->id, 'name' => 'Singapore']);


        // 4. JAPAN
        $japan = Country::firstOrCreate(
            ['code' => 'JPN'], 
            ['name' => 'Japan', 'is_international' => true]
        );

        City::firstOrCreate(['country_id' => $japan->id, 'name' => 'Tokyo']);
        City::firstOrCreate(['country_id' => $japan->id, 'name' => 'Kyoto']);
        City::firstOrCreate(['country_id' => $japan->id, 'name' => 'Osaka']);

        $this->command->info('✅ Destination data seeded successfully!');
    }
}