<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    /**
     * Create the first admin account.
     *
     * The password is hashed by the model's "hashed" cast.
     */
    public function run(): void
    {
        $email = (string) config('app.admin_seed.email');

        if (User::query()->where('email', $email)->exists()) {
            return;
        }

        $password = (string) config('app.admin_seed.password');

        if ($password === '') {
            $password = Str::password(16);

            $this->command?->warn("ADMIN_PASSWORD kosong. Password sementara untuk {$email}: {$password}");
        }

        User::query()->create([
            'name' => (string) config('app.admin_seed.name'),
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }
}
