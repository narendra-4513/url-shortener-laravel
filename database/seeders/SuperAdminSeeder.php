<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    

public function run(): void
{
    $email = 'superadmin@example.com';
    $password = Hash::make('password');

    // Insert user using raw SQL
    DB::statement("
        INSERT INTO users (name, email, password, created_at, updated_at)
        VALUES ('Super Admin', ?, ?, datetime('now'), datetime('now'))
    ", [$email, $password]);

    $userId = DB::getPdo()->lastInsertId();

    // Get SuperAdmin role id
    $roleId = DB::table('roles')->where('name', 'SuperAdmin')->value('id');

    // Attach role using raw SQL
    DB::statement("
        INSERT INTO role_user (user_id, role_id)
        VALUES (?, ?)
    ", [$userId, $roleId]);
}

}
