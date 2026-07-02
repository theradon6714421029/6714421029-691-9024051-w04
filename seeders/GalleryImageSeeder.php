<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryImageSeeder extends Seeder {
    public function run(): void {
        DB::table('gallery_image')->insert([
            [
                'gallery_id' => 1,
                'image_path' => 'images/university_event.jpg',
                'description' => 'ภาพกิจกรรมงานมหาลัย'
            ],
            [
                'gallery_id' => 2,
                'image_path' => 'images/trip.jpg',
                'description' => 'ภาพทริปเที่ยวทะเล'
            ],
        ]);
    }
}
