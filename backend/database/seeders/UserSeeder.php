<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = env('SEED_USER_EMAIL');
        $password = env('SEED_USER_PASSWORD');

        if (!$email || !$password) {
            return;
        }

        User::create([
            'firstname' => env('SEED_USER_FIRSTNAME', 'Demo'),
            'lastname' => env('SEED_USER_LASTNAME', 'User'),
            'email' => $email,
            'password' => \Hash::make($password),
            'username' => env('SEED_USER_USERNAME', 'demo'),
        ]);
    }
}
