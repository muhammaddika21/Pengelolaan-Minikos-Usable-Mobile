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
                'name' => 'Ibu',
                'email' => 'ibu@minikos.local',
                'password' => 'password',
            ],
            [
                'name' => 'Bapak',
                'email' => 'bapak@minikos.local',
                'password' => 'password',
            ],
        ];

        foreach ($admins as $admin) {
            User::firstOrCreate(
                ['email' => $admin['email']],
                [
                    'name' => $admin['name'],
                    'password' => $admin['password'],
                ]
            );
        }
    }
}
