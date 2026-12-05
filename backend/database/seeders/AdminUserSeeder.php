<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) config('content.admin.email', '');
        $password = (string) config('content.admin.password', '');

        if ($email === '' || $password === '') {
            $this->command?->warn('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env to create the admin account.');

            return;
        }

        $user = User::query()->firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => (string) config('content.admin.name', 'Kipanya Admin'),
            'password' => $password,
            'is_admin' => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $this->command?->info("Admin user ready: {$email}");
    }
}
