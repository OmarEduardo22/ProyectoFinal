<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EstudiantesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return DB::table('estudiantes')
            ->select(
                'codigo',
                'nombre',
                'apellido',
                'grado',
                'seccion',
                'activo'
            )
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get()
            ->map(function ($estudiante) {
                return [
                    $estudiante->codigo,
                    $estudiante->nombre,
                    $estudiante->apellido,
                    $estudiante->grado,
                    $estudiante->seccion,
                    $estudiante->activo ? 'Activo' : 'Inactivo',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Código',
            'Nombre',
            'Apellido',
            'Grado',
            'Sección',
            'Estado',
        ];
    }
}
