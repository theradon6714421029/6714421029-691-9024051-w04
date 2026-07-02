<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('staff')->insert([
            ['name' => 'สมชาย', 'position' => 'อาจารย์'],
            ['name' => 'สมหญิง', 'position' => 'เจ้าหน้าที่'],
            ['name' => 'อนันต์', 'position' => 'นักวิจัย'],
        ]);
    }
}
