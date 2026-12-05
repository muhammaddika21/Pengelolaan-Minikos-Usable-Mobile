<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'username' => 'ibu',
                'name' => 'Ibu',
                'email' => 'ibu@minikos.local',
                'password' => 'password',
            ],
            [
                'username' => 'bapak',
                'name' => 'Bapak',
                'email' => 'bapak@minikos.local',
                'password' => 'password',
            ],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['username' => $admin['username']],
                [
                    'name' => $admin['name'],
                    'email' => $admin['email'],
                    'password' => $admin['password'],
                ]
            );
        }
    }
}
