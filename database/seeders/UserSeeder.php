<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sub Umum',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'sub_umum',
        ]);

        User::create([
            'name' => 'Pegawai KPU',
            'email' => 'pegawai@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pegawai_kpu',
        ]);
    }
}
