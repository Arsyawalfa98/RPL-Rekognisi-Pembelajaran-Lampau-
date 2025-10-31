<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['role' => 'Super Admin'],
            ['role' => 'Member'],
            ['role' => 'Administrator Universitas'],
            ['role' => 'Administrator Prodi'],
            ['role' => 'Administrator Fakultas'],
            // Tambahkan role lain sesuai kebutuhan
        ];
        foreach ($roles as $role) {
            \App\Models\Roles::create($role);
        }
    }
}
