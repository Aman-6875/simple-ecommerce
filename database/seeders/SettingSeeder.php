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
        \App\Models\Setting::create([
            'site_name' => 'Ghorer Bazar',
            'contact_email' => 'support@ghorerbazar.com',
            'contact_phone' => '+8801700000000',
            'address' => 'Dhaka, Bangladesh',
            'currency_symbol' => '৳',
            'currency_code' => 'BDT',
        ]);
    }
}
