<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin ElectroHub',
            'email' => 'admin@electrohub.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create sample customer
        User::create([
            'name' => 'Customer Demo',
            'email' => 'customer@electrohub.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('Admin Login: admin@electrohub.com / password');
        $this->command->info('Customer Login: customer@electrohub.com / password');
    }
}