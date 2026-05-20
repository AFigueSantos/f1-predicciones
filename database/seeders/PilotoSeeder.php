<?php

namespace Database\Seeders;

use App\Models\Escuderia;
use App\Models\Piloto;
use Illuminate\Database\Seeder;

class PilotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener las escuderías para asociarlas por nombre
        $escuderias = Escuderia::all()->keyBy('nombre');

        $pilotos = [
            // Red Bull
            ['nombre_piloto' => 'Max Verstappen', 'numero' => 1, 'escuderia' => 'Oracle Red Bull Racing'],
            ['nombre_piloto' => 'Sergio Pérez', 'numero' => 11, 'escuderia' => 'Oracle Red Bull Racing'],

            // Mercedes
            ['nombre_piloto' => 'Lewis Hamilton', 'numero' => 44, 'escuderia' => 'Mercedes-AMG Petronas F1 Team'],
            ['nombre_piloto' => 'George Russell', 'numero' => 63, 'escuderia' => 'Mercedes-AMG Petronas F1 Team'],

            // Ferrari
            ['nombre_piloto' => 'Charles Leclerc', 'numero' => 16, 'escuderia' => 'Scuderia Ferrari'],
            ['nombre_piloto' => 'Carlos Sainz', 'numero' => 55, 'escuderia' => 'Scuderia Ferrari'],

            // McLaren
            ['nombre_piloto' => 'Lando Norris', 'numero' => 4, 'escuderia' => 'McLaren F1 Team'],
            ['nombre_piloto' => 'Oscar Piastri', 'numero' => 81, 'escuderia' => 'McLaren F1 Team'],

            // Aston Martin
            ['nombre_piloto' => 'Fernando Alonso', 'numero' => 14, 'escuderia' => 'Aston Martin Aramco Cognizant F1 Team'],
            ['nombre_piloto' => 'Lance Stroll', 'numero' => 18, 'escuderia' => 'Aston Martin Aramco Cognizant F1 Team'],

            // Alpine
            ['nombre_piloto' => 'Esteban Ocon', 'numero' => 31, 'escuderia' => 'BWT Alpine F1 Team'],
            ['nombre_piloto' => 'Pierre Gasly', 'numero' => 10, 'escuderia' => 'BWT Alpine F1 Team'],

            // Williams
            ['nombre_piloto' => 'Alexander Albon', 'numero' => 23, 'escuderia' => 'Williams Racing'],
            ['nombre_piloto' => 'Logan Sargeant', 'numero' => 2, 'escuderia' => 'Williams Racing'],

            // AlphaTauri
            ['nombre_piloto' => 'Yuki Tsunoda', 'numero' => 22, 'escuderia' => 'Scuderia AlphaTauri'],
            ['nombre_piloto' => 'Daniel Ricciardo', 'numero' => 3, 'escuderia' => 'Scuderia AlphaTauri'],

            // Alfa Romeo
            ['nombre_piloto' => 'Valtteri Bottas', 'numero' => 77, 'escuderia' => 'Alfa Romeo F1 Team Stake'],
            ['nombre_piloto' => 'Zhou Guanyu', 'numero' => 24, 'escuderia' => 'Alfa Romeo F1 Team Stake'],

            // Haas
            ['nombre_piloto' => 'Kevin Magnussen', 'numero' => 20, 'escuderia' => 'MoneyGram Haas F1 Team'],
            ['nombre_piloto' => 'Nico Hülkenberg', 'numero' => 27, 'escuderia' => 'MoneyGram Haas F1 Team'],
        ];

        foreach ($pilotos as $pilotoData) {
            $escuderiaNombre = $pilotoData['escuderia'];
            if (isset($escuderias[$escuderiaNombre])) {
                Piloto::create([
                    'nombre_piloto' => $pilotoData['nombre_piloto'],
                    'numero' => $pilotoData['numero'],
                    'escuderia_id' => $escuderias[$escuderiaNombre]->id,
                ]);
            }
        }
    }
}
