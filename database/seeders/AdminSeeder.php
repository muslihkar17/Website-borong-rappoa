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
        // Hapus semua data admin lama dari database
        Admin::truncate();

        // Buat akun admin baru
        Admin::create([
            'name' => 'Administrator Borong Rappoa',
            'email' => 'admin@borongrappoa.id',
            'password' => Hash::make('AdminBorongRappoa2026!'),
            'login_attempts' => 0,
        ]);
    }
}
