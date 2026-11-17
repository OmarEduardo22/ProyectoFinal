<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marcador extends Model
{
    protected $table = 'marcadores';

    protected $fillable = [
        'nombre',
        'ubicacion',
        'codigo',
        'activo',
    ];

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'marcador_id');
    }
}