<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndSuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        Role::firstOrCreate(['name' => 'user']);

        $superAdmin = User::firstOrCreate(
            ['email' => 'jeromeedward14@gmail.com'],
            [
                'name' => 'Jerome',
                'password' => Hash::make('Password123@'),
            ]
        );

        $superAdmin->assignRole($superAdminRole);
    }
}
