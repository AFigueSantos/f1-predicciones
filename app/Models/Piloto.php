<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Piloto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_piloto',
        'numero',
        'escuderia_id',
    ];

    public function escuderia(): BelongsTo
    {
        return $this->belongsTo(Escuderia::class);
    }
}
