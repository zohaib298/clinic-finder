<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Public demo admin — the live demo signs in as this user from a button.
        User::updateOrCreate(
            ['email' => 'demo@clinicfinder.test'],
            ['name' => 'Demo Admin', 'password' => Hash::make('demo-only-password')],
        );

        $this->call(FacilitySeeder::class);
    }
}
