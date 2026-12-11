<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * `php artisan migrate --seed` fills a local database with demo content.
     * It refuses to run in production: real sites start empty and get their
     * first administrator from `php artisan app:make-admin you@example.com`.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command->warn('Demo content is not seeded in production.');

            return;
        }

        $this->call([
            DemoUsersSeeder::class,
            DemoPagesSeeder::class,
            DemoBlogSeeder::class,
            DemoShopSeeder::class,
        ]);
    }
}
