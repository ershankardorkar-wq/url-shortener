<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'superadmin@example.com'], // avoid duplicate
            [
                'name'       => 'Super Admin',
                'password'   => Hash::make('password'),
                'role'       => 'super_admin',
               
            ]
        );
    }
}