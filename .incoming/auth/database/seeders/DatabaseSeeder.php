<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@onecare.test'],
            [
                'name' => 'Admin OneCare',
                'password' => 'OneCare@2026',
                'is_admin' => true,
            ],
        );
    }
}
