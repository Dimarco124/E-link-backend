<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('FILAMENT_ADMIN_PASSWORD', 'password');

        User::updateOrCreate(
            ['email' => 'admin@e-link.ci'],
            [
                'name' => 'Admin E-Link',
                'password' => Hash::make($password),
            ]
        );
    }
}
