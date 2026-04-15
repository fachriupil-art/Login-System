<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat Akun Admin Master
        User::create([
            'name'     => 'Admin Jasa Printer',
            'email'    => 'admin@gmail.com',
            'phone'    => '081234567890',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);
        
        $this->command->info('Akun Admin berhasil dibuat!');
        $this->command->info('Email: admin@gmail.com');
        $this->command->info('Password: admin123');
    }
}
