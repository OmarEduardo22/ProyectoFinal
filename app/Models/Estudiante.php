<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estudiante extends Model
{
    protected $table = 'estudiantes';

    protected $fillable = [
        'codigo',
        'nombre',
        'apellido',
        'grado',
        'seccion',
        'activo',
    ];

    public function encargados(): BelongsToMany
    {
        return $this->belongsToMany(
            Encargado::class,
            'estudiante_encargado',
            'estudiante_id',
            'encargado_id'
        )->withPivot('parentesco', 'principal')
         ->withTimestamps();
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }
}