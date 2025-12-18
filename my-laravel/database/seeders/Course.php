<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Course extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('course')->insert([
            'name' => 'Course 1',
            'description' => 'Description 1',
            'price' => 10.00,
        ]);

        DB::table('course')->insert([
            'name' => 'Course 2',
            'description' => 'Description 2',
            'price' => 20.00,
        ]);

        DB::table('course')->insert([
            'name' => 'Course 3',
            'description' => 'Description 3',
            'price' => 30.00,
        ]);
    }
}
