<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Setting::set('app_name', 'Kebun Suci Management', 'text');
        \App\Models\Setting::set('app_logo', null, 'image');
        \App\Models\Setting::set('app_theme', 'light', 'text'); // light, dark
    }
}
