<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // ينشئ حساب المسؤول من القيم الموجودة في ملف .env
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command->error('Add ADMIN_EMAIL and ADMIN_PASSWORD to .env, then run: php artisan db:seed');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => 'مسؤول المختبر', 'password' => $password],
        );
    }
}
