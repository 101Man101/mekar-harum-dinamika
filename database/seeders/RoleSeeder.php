<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 2 Role Saja
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'marketing']);

        // 2. Buat akun Admin (Pemilik/Manajer/Verifikator)
        $admin = User::firstOrCreate(
            ['email' => 'admin@broker.com'],
            [
                'name' => 'Administrator Broker',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole('admin');

        // 3. Buat akun Marketing
        $marketing = User::firstOrCreate(
            ['email' => 'marketing@broker.com'],
            [
                'name' => 'Staf Marketing',
                'password' => Hash::make('password'),
            ]
        );
        $marketing->assignRole('marketing');
    }
}