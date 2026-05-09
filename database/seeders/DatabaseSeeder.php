<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create 2 mahasiswas
        $data = [
            ['nama' => 'Teguh Bagas', 'nim' => '1234567890'],
            ['nama' => 'John Doe', 'nim' => '0987654321'],
        ];

        foreach ($data as $item) {
            \App\Models\Mahasiswa::create($item);
        }
    }
}
