<?php

namespace Database\Seeders;

use App\Models\CommunitySetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunitySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CommunitySetting::firstOrCreate([], CommunitySetting::getDefaultAttributes());
    }
}
