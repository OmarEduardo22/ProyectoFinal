<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Encargado extends Model
{
    protected $table = 'encargados';

    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'email',
        'activo',
    ];

    public function estudiantes(): BelongsToMany
    {
        return $this->belongsToMany(
            Estudiante::class,
            'estudiante_encargado',
            'encargado_id',
            'estudiante_id'
        )->withPivot('parentesco', 'principal')
         ->withTimestamps();
    }
}