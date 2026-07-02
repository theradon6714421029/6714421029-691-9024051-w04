<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tag')->insert([
            ['tag_name' => 'Laravel'],
            ['tag_name' => 'Flutter'],
            ['tag_name' => 'Database'],
        ]);
    }
}
