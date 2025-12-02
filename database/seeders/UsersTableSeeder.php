<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            [
                'name' => 'CEO User',
                'email' => 'ceo@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'executive',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Admin User',
                'email' => 'admin@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Project Manager',
                'email' => 'pm@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'project_manager',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'HR User',
                'email' => 'hr@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'hr',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Accounting User',
                'email' => 'accounting@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'accounting',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Normal Employee',
                'email' => 'employee@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'employee',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Visitor User',
                'email' => 'visitor@telcovantage.com',
                'password' => Hash::make('password@123'),
                'role' => 'visitor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
