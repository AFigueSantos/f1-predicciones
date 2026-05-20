<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Carrera extends Model
{
    protected $fillable = [
        'nombre',
        'circuito',
        'is_sprint',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'is_sprint' => 'boolean',
    ];

    public function predicciones(): HasMany
    {
        return $this->hasMany(Prediccion::class);
    }

    public function resultado(): HasOne
    {
        return $this->hasOne(Resultado::class);
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string|null $fechaDesde
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeProxima($query, $fechaDesde = null)
    {
        return $query->where('fecha', '>', $fechaDesde ?? today())->orderBy('fecha', 'asc');
    }
}
