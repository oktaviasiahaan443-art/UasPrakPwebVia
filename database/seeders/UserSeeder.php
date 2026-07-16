<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus user yang ada
        User::truncate();
        
        // Buat user member dengan email member@gmail.com
        User::create([
            'name' => 'Member User',
            'email' => 'member@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);

        // Buat user admin dengan email admin@gmail.com
        User::create([
            'name' => 'Admin Lapangan',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin_lapangan',
        ]);
        
        // Tambahan user untuk testing
        User::create([
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);
        
        $this->command->info('✅ User berhasil dibuat!');
        $this->command->info('📧 Member: member@gmail.com');
        $this->command->info('📧 Admin: admin@gmail.com');
        $this->command->info('🔑 Password: password123');
    }
}