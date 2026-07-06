<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@lunicreative.ma'],
            [
                'name'              => 'Administrateur',
                'email'             => 'admin@lunicreative.ma',
                'password'          => bcrypt('Admin@2024!'),
                'email_verified_at' => now(),
            ]
        );
    }
}