<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the first admin account.
     *
     * The password is hashed by the model's "hashed" cast.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@kopikali.test');

        User::query()->firstOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Admin KopiKali'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
        );
    }
}
