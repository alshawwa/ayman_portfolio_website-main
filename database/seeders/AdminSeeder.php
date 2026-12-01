<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@aymanalferea.com');

        if (User::where('email', $email)->exists()) {
            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(16, symbols: false);

        User::create(['name' => 'أيمن الفرع', 'email' => $email, 'password' => $password]);

        if (! env('ADMIN_PASSWORD')) {
            $this->command->warn("Admin created: {$email} / {$password} — change it after first login.");
        }
    }
}
