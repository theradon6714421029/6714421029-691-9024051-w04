<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('organization')->insert([
            ['name' => 'ชมรมคอมพิวเตอร์'],
            ['name' => 'สโมสรนักศึกษา'],
            ['name' => 'ชมรมดนตรี'],
        ]);
    }
}
