<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah user sudah ada
        $user = User::where('email', 'admin@bookshelf.app')->first();

        if (!$user) {
            // Buat user baru jika belum ada
            $user = User::create([
                'name' => 'Admin Bookshelf',
                'email' => 'admin@bookshelf.app',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);

            $this->command->info('Admin user created!');
        } else {
            // Update password jika user sudah ada
            $user->update([
                'password' => Hash::make('password'),
                'name' => 'Admin Bookshelf',
            ]);

            $this->command->info('Admin user updated!');
        }

        $this->command->info('Email: admin@bookshelf.app');
        $this->command->info('Password: password');
    }
}
