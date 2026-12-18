<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        $adminRole = DB::table('roles')->where('name', 'admin')->first();

        if (!$adminRole) {
            $this->command->info('Admin role not found. Please run RoleSeeder first.');
            return;
        }

        // Insert admin user
        DB::table('users')->insert([
            'id' => 1,
            'uuid' => Str::uuid(),
            'role_id' => $adminRole->id,
            'name' => 'Super Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'phone' => '1234567890',
            'password' => Hash::make('Admin@123#$%'), 
            'is_active' => true,
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Admin user seeded successfully.');
    }
}
