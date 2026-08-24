<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(['email' => 'admin@borongrappoa.id'], [
            'name' => 'Administrator Borong Rappoa',
            'password' => Hash::make('AdminBorongRappoa2026!'),
            'login_attempts' => 0,
        ]);

        Admin::updateOrCreate(['email' => 'admin1@gmail.com'], [
            'name' => 'Admin Utama',
            'password' => Hash::make('KUCING13#@'),
            'login_attempts' => 0,
        ]);
    }
}
