<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@avianedu.local')],
            [
                'name' => env('ADMIN_NAME', 'AvianEdu Admin'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe-AvianEdu-2026!')),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}

