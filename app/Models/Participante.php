<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participante extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'participante',
    ];

    public function predicciones(): HasMany
    {
        return $this->hasMany(Prediccion::class);
    }
}
