<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (! is_string($username) || $username === '' || ! is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_USERNAME and ADMIN_PASSWORD before seeding the admin account.');
        }

        $admin = User::firstOrNew(['username' => $username]);
        $admin->forceFill([
            'name' => 'MMC Administrator',
            'email' => $username.'@admin.local',
            'password' => $password,
            'is_admin' => true,
        ])->save();

        $this->call(ProductSeeder::class);
    }
}
