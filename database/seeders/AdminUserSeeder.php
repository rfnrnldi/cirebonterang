<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Buat admin utama
        User::updateOrCreate(
            ['email' => 'admin@pju.com'],
            [
                'name' => 'Admin PJU',
                'email' => 'admin@pju.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now()
            ]
        );

        // Buat admin backup (opsional)
        User::updateOrCreate(
            ['email' => 'superadmin@pju.com'],
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@pju.com',
                'password' => Hash::make('superadmin123'),
                'role' => 'admin',
                'phone' => '081234567891',
                'is_active' => true,
                'email_verified_at' => now()
            ]
        );

        $this->command->info('Admin users created successfully:');
        $this->command->info('Email: admin@pju.com | Password: admin123');
        $this->command->info('Email: superadmin@pju.com | Password: superadmin123');
    }
}

