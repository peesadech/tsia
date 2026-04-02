<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@tsia.com',
            'password' => 'password123',
            'role' => 'super_admin',
            'status' => true,
        ]);

        Admin::create([
            'name' => 'Editor',
            'email' => 'editor@tsia.com',
            'password' => 'password123',
            'role' => 'editor',
            'status' => true,
        ]);
    }
}
