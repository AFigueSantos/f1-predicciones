<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resultado extends Model
{
    protected $fillable = [
        'carrera_id',
        'p1_piloto_id',
        'p2_piloto_id',
        'p3_piloto_id',
        'safety_car',
        'abandono_piloto_id',
    ];

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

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
