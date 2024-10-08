<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WebsiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('levels')->insert([
            'name' => 'VIP 1',
            'target' => '1000',
            'low_target' => '800',
            'ratio' => '3',
            'text' => '3',
            'image' => 'default.png',
        ]);

        DB::table('currency')->insert([
            'name' => 'دولار',
            'short' => 'USD',
            'code' => '$',   
            'exchange_rate' => '1'
        ]);

        DB::table('users')->insert([
            'name' => 'super admin',
            'email' => 'example@example.com',
            'password' => Hash::make('example@example.com'),   
            'phone' => '',
            'adress' => '',
            'role_as' => 'superadmin',
            'lastSeen' => now()
        ]);
    }
}
