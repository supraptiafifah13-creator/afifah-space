<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'nurafifahuswatunkh@gmail.com');
        $password = env('ADMIN_PASSWORD');

        if (blank($password)) {
            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Nur Afifah Uswatun Khasanah',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}