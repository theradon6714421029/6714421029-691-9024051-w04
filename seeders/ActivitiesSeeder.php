<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitiesSeeder extends Seeder {
    public function run(): void {
        DB::table('activities')->insert([
            ['name' => 'ประชุมวิชาการ'],
            ['name' => 'อบรมเขียนโปรแกรม'],
            ['name' => 'แข่งขันกีฬา'],
        ]);
    }
}
