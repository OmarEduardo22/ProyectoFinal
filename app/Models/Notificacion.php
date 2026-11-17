<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'asistencia_id',
        'encargado_id',
        'telefono',
        'tipo',
        'mensaje',
        'estado',
        'proveedor_id',
        'error',
        'enviado_at',
    ];

    public function asistencia(): BelongsTo
    {
        return $this->belongsTo(Asistencia::class);
    }

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(Encargado::class);
    }
}