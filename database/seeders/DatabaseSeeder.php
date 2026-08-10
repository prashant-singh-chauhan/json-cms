<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // The account used to sign in to /admin. Change the password before going live.
        User::updateOrCreate(
            ['email' => 'admin@webreca.com'],
            [
                'name' => 'Webreca Admin',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // A non-admin account, handy for checking that /admin is properly locked down.
        User::updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        // The launch-ready site content, then realistic placeholder demo content.
        $this->call([
            WebrecaSiteSeeder::class,
            DemoContentSeeder::class,
        ]);
    }
}
