<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EscuderiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('escuderias')->insert([
            ['nombre' => 'Oracle Red Bull Racing'],
            ['nombre' => 'Mercedes-AMG Petronas F1 Team'],
            ['nombre' => 'Scuderia Ferrari'],
            ['nombre' => 'McLaren F1 Team'],
            ['nombre' => 'Aston Martin Aramco Cognizant F1 Team'],
            ['nombre' => 'BWT Alpine F1 Team'],
            ['nombre' => 'Williams Racing'],
            ['nombre' => 'Scuderia AlphaTauri'],
            ['nombre' => 'Alfa Romeo F1 Team Stake'],
            ['nombre' => 'MoneyGram Haas F1 Team'],
        ]);
    }
}
