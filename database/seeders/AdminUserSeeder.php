<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@imobia.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'credits' => 99999,
            'creci' => '000000',
        ]);
    }
}