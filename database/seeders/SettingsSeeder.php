<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $settings = [
            "mail_host" => "https://example.com",
            "mail_port" => "22",
            "mail_username" => "test",
            "mail_encrypt" => "test",
            "mail_pass" => "test",
            "mail_from" => "test@example.com"
        ];
        foreach ($settings as $key => $value) {
            DB::table('settings')->insert([
                'key' => $key ,
                'value' => $value,
            ]);
            
        }
    }
}
