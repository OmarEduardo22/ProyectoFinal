<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class AsistenciasExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return DB::table('asistencias')
            ->join(
                'estudiantes',
                'asistencias.estudiante_id',
                '=',
                'estudiantes.id'
            )
            ->select(
                'estudiantes.nombre',
                'estudiantes.apellido',
                'asistencias.fecha',
                'asistencias.hora_entrada',
                'asistencias.hora_salida',
                'asistencias.estado'
            )
            ->orderByDesc('asistencias.fecha')
            ->orderBy('estudiantes.nombre')
            ->get()
            ->map(function ($asistencia) {
                return [
                    $asistencia->nombre . ' ' . $asistencia->apellido,
                    $asistencia->fecha,
                    $asistencia->hora_entrada,
                    $asistencia->hora_salida,
                    ucfirst($asistencia->estado),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Estudiante',
            'Fecha',
            'Hora de entrada',
            'Hora de salida',
            'Estado',
        ];
    }
}
