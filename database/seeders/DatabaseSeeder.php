<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil seeder lain agar dijalankan secara berurutan
        $this->call([
            AdminSeeder::class,
            ProductSeeder::class,
        ]);
    }
}