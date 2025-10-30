<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Using the model's 'hashed' cast, assigning a plain string
        // will automatically hash the password using the configured hasher.
        User::updateOrCreate(
            ['email' => 'admin5@gmail.com'],
            [
                'name' => 'Admin',
                'password' => 'admin123',
            ]
        );
    }
}
