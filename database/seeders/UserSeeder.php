<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create();
        $defaultUserEmail = env('DEFAULT_USER_EMAIL', 'user@user.user');
        $passwordHash = env('DEFAULT_USER_PASSWORD_HASH');
        if (is_string($passwordHash) && $passwordHash !== '' && !User::where('email', $defaultUserEmail)->exists()) {
            User::factory()->create([
                'name' => env('DEFAULT_USER_NAME', 'User McUserface'),
                'email' => $defaultUserEmail,
                'password' => $passwordHash,
            ]);
        }
    }
}
