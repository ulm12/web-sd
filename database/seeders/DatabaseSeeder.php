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
        $admin = User::firstOrCreate(
            ['email' => 'admin@sdn138janggabaru.sch.id'],
            [
                'name' => 'Admin SDN 138/1 Jangga Baru',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        $admin->forceFill(['is_admin' => true])->save();

        $this->call([
            LandingContentSeeder::class,
        ]);
    }
}
