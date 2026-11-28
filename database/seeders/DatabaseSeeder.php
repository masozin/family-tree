<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat roles
        Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'family_admin']);

        // Buat super admin
        $admin = User::create([
            'name'     => 'Super Admin',
            'email'    => 'admin@familytree.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('super_admin');
    }
}
