<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', '');
        $password = (string) env('ADMIN_PASSWORD', '');
        if ($email === '' || $password === '') {
            $this->command?->warn('Admin tidak dibuat. Isi ADMIN_EMAIL dan ADMIN_PASSWORD pada .env, lalu jalankan php artisan db:seed --class=AdminUserSeeder.');
            return;
        }
        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Administrator', 'password' => Hash::make($password)]
        );
        $this->command?->info("Akun admin siap: {$email}");
    }
}
