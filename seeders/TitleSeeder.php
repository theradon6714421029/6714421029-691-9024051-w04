<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TitleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('title')->insert([
            ['name' => 'นาย'],
            ['name' => 'นางสาว'],
            ['name' => 'ดร.'],
        ]);
    }
}
