<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@fota.church',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $officers = [
            ['name' => 'Grace Adeyemi', 'assigned_group' => 'Youth'],
            ['name' => 'Samuel Okafor', 'assigned_group' => "Men's Fellowship"],
            ['name' => 'Ruth Bello', 'assigned_group' => "Women's Fellowship"],
            ['name' => 'David Nwachukwu', 'assigned_group' => 'Choir'],
            ['name' => 'Esther Ibrahim', 'assigned_group' => 'Ushering'],
        ];

        foreach ($officers as $index => $officer) {
            User::create([
                'name' => $officer['name'],
                'email' => 'officer'.($index + 1).'@fota.church',
                'password' => 'password',
                'role' => 'officer',
                'assigned_group' => $officer['assigned_group'],
                'phone' => '080'.random_int(10000000, 99999999),
                'is_active' => true,
            ]);
        }
    }
}
