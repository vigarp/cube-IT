<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Panitia CUBE-IT 2026',
                'email' => 'admin@cubeit.unpam.ac.id',
                'password' => Hash::make('password'),
            ],
        );

        $this->call([
            EventTrackSeeder::class,
            MerchandiseSeeder::class,
        ]);
    }
}
