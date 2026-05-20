<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Participante;
use Faker\Factory as Faker;

class ParticipanteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creamos una instancia de Faker
        $faker = Faker::create();

        // Iteramos 30 veces para crear 30 participantes
        for ($i = 0; $i < 30; $i++) {
            Participante::create([
                'participante' => $faker->name(), // Genera un nombre aleatorio
            ]);
        }
    }
}
