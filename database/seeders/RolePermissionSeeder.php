<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        // Create roles
        $adminRole = Role::create(['name' => 'admin']);
        $userRole = Role::create(['name' => 'user']);
        
        // Create admin user
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => 1, // Assuming role_id 1 is admin
            'is_active' => true,
        ]);
        $admin->assignRole('admin');
        
        // Create regular users
        $user1 = User::create([
            'name' => 'John Doe',
            'email' => 'user1@example.com',
            'password' => Hash::make('user123'),
            'role_id' => 2, // Assuming role_id 2 is user
            'is_active' => true,
        ]);
        $user1->assignRole('user');

        $user2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'user2@example.com',
            'password' => Hash::make('user123'),
            'role_id' => 2, // Assuming role_id 2 is user
            'is_active' => true,
        ]);

        $user2->assignRole('user');
    }
}