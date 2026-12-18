<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'guard_name' => 'admin'],
            ['name' => 'vendor', 'guard_name' => 'web'],
            ['name' => 'customer', 'guard_name' => 'web'],
            ['name' => 'support', 'guard_name' => 'web'],
            ['name' => 'delivery', 'guard_name' => 'web'],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->insert([
                'uuid' => Str::uuid(),
                'name' => $role['name'],
                'guard_name' => $role['guard_name'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
