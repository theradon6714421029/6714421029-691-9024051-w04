<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder {
    public function run(): void {
        DB::table('gallery')->insert([
            ['name' => 'งานมหาลัย'],
            ['name' => 'ทริปเที่ยว'],
        ]);
    }
}
