<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prediccion extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'predicciones';

    protected $fillable = [
        'participante_id',
        'carrera_id',
        'is_sprint',
        'p1_piloto_id',
        'p2_piloto_id',
        'p3_piloto_id',
        'safety_car',
        'abandono_piloto_id',
        'puntos_obtenidos',
    ];

    /**
     * Obtiene el participante al que pertenece la predicción.
     */
    public function participante(): BelongsTo
    {
        return $this->belongsTo(Participante::class);
    }

    /**
     * Obtiene la carrera de la predicción.
     */
    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    // Definimos una relación para cada posición del podio.
    // Es importante especificar la clave foránea porque no sigue la convención de Laravel.

    public function pilotoP1(): BelongsTo
    {
        return $this->belongsTo(Piloto::class, 'p1_piloto_id');
    }

    public function pilotoP2(): BelongsTo
    {
        return $this->belongsTo(Piloto::class, 'p2_piloto_id');
    }

    public function pilotoP3(): BelongsTo
    {
        return $this->belongsTo(Piloto::class, 'p3_piloto_id');
    }

    public function pilotoAbandono(): BelongsTo
    {
        return $this->belongsTo(Piloto::class, 'abandono_piloto_id');
    }
}
