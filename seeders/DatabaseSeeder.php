<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // เรียกใช้ Seeder ที่เราสร้างขึ้น
        $this->call([
            TagSeeder::class,
            GallerySeeder::class,
            GalleryImageSeeder::class,
            ActivitiesSeeder::class,
            OrganizationSeeder::class,
            CommunitySeeder::class,
            TitleSeeder::class,
            StaffSeeder::class,
        ]);
    }
}
