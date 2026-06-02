<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Superadmin (Kamu)
        User::create([
            'name'     => 'Zacky Putra Setyawan',
            'email'    => 'admin@techwise.com',
            'password' => Hash::make('password123'),
            'role'     => 'superadmin',
            'phone'    => '081234567890',
            'address'  => 'Cikampek, Jawa Barat'
        ]);

        User::create([
            'name'     => 'Customer',
            'email'    => 'user@techwise.com',
            'password' => Hash::make('password123'),
            'role'     => 'customer',
        ]);
    }
}