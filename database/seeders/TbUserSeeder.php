<?php

namespace Database\Seeders;

use App\Models\TbUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TbUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['nama_lengkap' => 'Admin Utama',  'username' => 'admin',    'password' => Hash::make('admin123'),    'role' => 'admin',   'status_aktif' => 1],
            ['nama_lengkap' => 'Petugas Satu', 'username' => 'petugas1', 'password' => Hash::make('petugas123'),  'role' => 'petugas', 'status_aktif' => 1],
            ['nama_lengkap' => 'Petugas Dua',  'username' => 'petugas2', 'password' => Hash::make('petugas123'),  'role' => 'petugas', 'status_aktif' => 1],
            ['nama_lengkap' => 'Owner',         'username' => 'owner',    'password' => Hash::make('owner123'),    'role' => 'owner',   'status_aktif' => 1],
        ];

        foreach ($users as $user) {
            TbUser::create($user);
        }
    }
}
