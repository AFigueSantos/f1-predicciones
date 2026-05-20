<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Escuderia extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function pilotos(): HasMany
    {
        return $this->hasMany(Piloto::class);
    }
}
