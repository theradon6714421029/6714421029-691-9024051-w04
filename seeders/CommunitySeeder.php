<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommunitySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('community')->insert([
            ['name' => 'ชุมชนตลาด'],
            ['name' => 'ชุมชนวัด'],
            ['name' => 'ชุมชนโรงเรียน'],
        ]);
    }
}
