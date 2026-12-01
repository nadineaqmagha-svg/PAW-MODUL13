<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'code' => 'FE',
                'name' => 'FrontEnd Developer',
                'description' => 'Front End Developer',
            ],
            [
                'code' => 'BE',
                'name' => 'BackEnd Developer',
                'description' => 'Back End Developer',
            ],
            [
                'code' => 'SA',
                'name' => 'SystemAnalist',
                'description' => 'System Analist',
            ],
        ]);
    }
}