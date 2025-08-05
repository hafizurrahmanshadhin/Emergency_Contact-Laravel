<?php

namespace Database\Seeders;

use Database\Seeders\ContactSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\FirebaseTokenSeeder;
use Database\Seeders\NotificationsSeeder;
use Database\Seeders\SystemSettingSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $this->call([
            UserSeeder::class,
            SystemSettingSeeder::class,
            ContentSeeder::class,
            ContactSeeder::class,
            FirebaseTokenSeeder::class,
            NotificationsSeeder::class,
        ]);
    }
}
