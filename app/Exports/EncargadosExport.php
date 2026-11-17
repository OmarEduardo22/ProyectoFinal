<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EncargadosExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return DB::table('encargados as en')
            ->leftJoin(
                'estudiante_encargado as ee',
                'en.id',
                '=',
                'ee.encargado_id'
            )
            ->leftJoin(
                'estudiantes as es',
                'ee.estudiante_id',
                '=',
                'es.id'
            )
            ->select(
                'en.nombre',
                'en.apellido',
                'en.telefono',
                'en.email',
                'en.activo',
                'es.codigo',
                'es.nombre as estudiante_nombre',
                'es.apellido as estudiante_apellido',
                'ee.parentesco',
                'ee.principal'
            )
            ->orderBy('en.nombre')
            ->orderBy('en.apellido')
            ->get()
            ->map(function ($encargado) {
                return [
                    $encargado->nombre,
                    $encargado->apellido,
                    $encargado->telefono,
                    $encargado->email,
                    $encargado->activo ? 'Activo' : 'Inactivo',
                    $encargado->codigo,
                    trim(
                        ($encargado->estudiante_nombre ?? '') . ' ' .
                        ($encargado->estudiante_apellido ?? '')
                    ),
                    $encargado->parentesco,
                    $encargado->principal === null
                        ? ''
                        : ($encargado->principal ? 'Sí' : 'No'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nombre del encargado',
            'Apellido del encargado',
            'Teléfono',
            'Correo electrónico',
            'Estado',
            'Código del estudiante',
            'Estudiante relacionado',
            'Parentesco',
            'Encargado principal',
        ];
    }
}
