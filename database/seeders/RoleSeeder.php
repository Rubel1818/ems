<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);  // DS Admin
        Role::firstOrCreate(['name' => 'Ictadmin', 'guard_name' => 'web']); //ICT Cell
        Role::firstOrCreate(['name' => 'employee', 'guard_name' => 'web']); //AO for Punishment , Service Upload
        Role::firstOrCreate(['name' => 'UserDashboard', 'guard_name' => 'web']); // Reporting user
        Role::firstOrCreate(['name' => 'stuff', 'guard_name' => 'web']); // normal user 
    }
}
