<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Carrera;
use Illuminate\Database\Seeder;

class CarreraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $carreras = [
            ['nombre' => 'Gran Premio de Bahrain', 'circuito' => 'Bahrain International Circuit', 'fecha' => '2025-03-02', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Arabia Saudita', 'circuito' => 'Jeddah Corniche Circuit', 'fecha' => '2025-03-09', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Australia', 'circuito' => 'Albert Park', 'fecha' => '2025-03-23', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Japón', 'circuito' => 'Suzuka Circuit', 'fecha' => '2025-04-06', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de China', 'circuito' => 'Shanghai International Circuit', 'fecha' => '2025-04-20', 'is_sprint' => true],
            ['nombre' => 'Gran Premio de Miami', 'circuito' => 'Miami International Autodrome', 'fecha' => '2025-05-04', 'is_sprint' => true],
            ['nombre' => 'Gran Premio de Emilia Romagna', 'circuito' => 'Imola Circuit', 'fecha' => '2025-05-18', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Mónaco', 'circuito' => 'Circuit de Monaco', 'fecha' => '2025-05-25', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Canadá', 'circuito' => 'Circuit Gilles Villeneuve', 'fecha' => '2025-06-08', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de España', 'circuito' => 'Circuit de Barcelona-Catalunya', 'fecha' => '2025-06-22', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Austria', 'circuito' => 'Red Bull Ring', 'fecha' => '2025-06-29', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Gran Bretaña', 'circuito' => 'Silverstone Circuit', 'fecha' => '2025-07-06', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Bélgica', 'circuito' => 'Circuit de Spa-Francorchamps', 'fecha' => '2025-07-27', 'is_sprint' => true],
            ['nombre' => 'Gran Premio de Hungría', 'circuito' => 'Hungaroring', 'fecha' => '2025-08-03', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de los Países Bajos', 'circuito' => 'Zandvoort', 'fecha' => '2025-08-31', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Italia', 'circuito' => 'Monza', 'fecha' => '2025-09-07', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Azerbaiyán', 'circuito' => 'Baku City Circuit', 'fecha' => '2025-09-21', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Singapur', 'circuito' => 'Marina Bay Street Circuit', 'fecha' => '2025-10-05', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Estados Unidos', 'circuito' => 'Circuit of the Americas', 'fecha' => '2025-10-19', 'is_sprint' => true],
            ['nombre' => 'Gran Premio de México', 'circuito' => 'Autódromo Hermanos Rodríguez', 'fecha' => '2025-10-26', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Brasil', 'circuito' => 'Interlagos', 'fecha' => '2025-11-09', 'is_sprint' => true],
            ['nombre' => 'Gran Premio de Las Vegas', 'circuito' => 'Las Vegas Strip Circuit', 'fecha' => '2025-11-22', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Qatar', 'circuito' => 'Losail International Circuit', 'fecha' => '2025-11-30', 'is_sprint' => false],
            ['nombre' => 'Gran Premio de Abu Dhabi', 'circuito' => 'Yas Marina Circuit', 'fecha' => '2025-12-07', 'is_sprint' => false],
        ];
        foreach ($carreras as $carrera) {
            Carrera::create($carrera);
        }
    }
}
