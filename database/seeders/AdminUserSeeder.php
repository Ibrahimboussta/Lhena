<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $attributes = [
            'name' => 'Admin',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ];

        if (Schema::hasColumn('users', 'email_verified_at')) {
            $attributes['email_verified_at'] = now();
        }

        User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            $attributes,
        );
    }
}
