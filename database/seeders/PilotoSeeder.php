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
            ['nombre_piloto' => 'Isack Hadjar', 'numero' => 6, 'escuderia' => 'Oracle Red Bull Racing'],

            // Mercedes
            ['nombre_piloto' => 'Kimi Antonelli', 'numero' => 12, 'escuderia' => 'Mercedes-AMG Petronas F1 Team'],
            ['nombre_piloto' => 'George Russell', 'numero' => 63, 'escuderia' => 'Mercedes-AMG Petronas F1 Team'],

            // Ferrari
            ['nombre_piloto' => 'Charles Leclerc', 'numero' => 16, 'escuderia' => 'Scuderia Ferrari'],
            ['nombre_piloto' => 'Lewis Hamilton', 'numero' => 44, 'escuderia' => 'Scuderia Ferrari'],

            // McLaren
            ['nombre_piloto' => 'Lando Norris', 'numero' => 4, 'escuderia' => 'McLaren F1 Team'],
            ['nombre_piloto' => 'Oscar Piastri', 'numero' => 81, 'escuderia' => 'McLaren F1 Team'],

            // Aston Martin
            ['nombre_piloto' => 'Fernando Alonso', 'numero' => 14, 'escuderia' => 'Aston Martin Aramco Cognizant F1 Team'],
            ['nombre_piloto' => 'Lance Stroll', 'numero' => 18, 'escuderia' => 'Aston Martin Aramco Cognizant F1 Team'],

            // Alpine
            ['nombre_piloto' => 'Franco Colapinto', 'numero' => 43, 'escuderia' => 'BWT Alpine F1 Team'],
            ['nombre_piloto' => 'Pierre Gasly', 'numero' => 10, 'escuderia' => 'BWT Alpine F1 Team'],

            // Williams
            ['nombre_piloto' => 'Alexander Albon', 'numero' => 23, 'escuderia' => 'Williams Racing'],
            ['nombre_piloto' => 'Carlos Sainz', 'numero' => 55, 'escuderia' => 'Williams Racing'],

            // Racing Bulls
            ['nombre_piloto' => 'Liam Lawson', 'numero' => 30, 'escuderia' => 'Racing Bulls'],
            ['nombre_piloto' => 'Arvid Lindblad', 'numero' => 41, 'escuderia' => 'Racing Bulls'],

            // Audi
            ['nombre_piloto' => 'Nico Hülkenberg', 'numero' => 27, 'escuderia' => 'Audi F1 Team'],
            ['nombre_piloto' => 'Gabriel Bortoleto', 'numero' => 5, 'escuderia' => 'Audi F1 Team'],

            // Haas
            ['nombre_piloto' => 'Esteban Ocon', 'numero' => 31, 'escuderia' => 'Toyota Haas F1 Team'],
            ['nombre_piloto' => 'Oliver Bearman', 'numero' => 87, 'escuderia' => 'Toyota Haas F1 Team'],

             // Cadillac
            ['nombre_piloto' => 'Valtteri Bottas', 'numero' => 77, 'escuderia' => 'Cadillac F1 Team'],
            ['nombre_piloto' => 'Sergio Pérez', 'numero' => 11, 'escuderia' => 'Cadillac F1 Team'],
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
