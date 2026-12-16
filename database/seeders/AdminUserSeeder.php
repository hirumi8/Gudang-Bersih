<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (! is_string($username) || trim($username) === '' || ! is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_USERNAME and ADMIN_PASSWORD before provisioning the admin user.');
        }

        User::updateOrCreate(
            ['username' => trim($username)],
            ['password' => Hash::make($password)],
        );
    }
}
