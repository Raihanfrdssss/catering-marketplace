<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $email = config('kami.admin.email');
        $password = config('kami.admin.password');
        if (! is_string($email) || ! filter_var($email, FILTER_VALIDATE_EMAIL) || ! is_string($password) || strlen($password) < 12) {
            return;
        }

        if (User::where('role', 'admin')->exists() || User::where('email', $email)->exists()) {
            return;
        }

        User::create(['name' => config('kami.admin.name'), 'email' => $email, 'password' => $password, 'role' => 'admin']);
    }
}
