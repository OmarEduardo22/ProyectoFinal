<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ReporteGeneralExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        $hoy = now()->toDateString();

        $datos = [
            ['Fecha del reporte', $hoy],

            ['Total de estudiantes', DB::table('estudiantes')->count()],
            ['Estudiantes activos', DB::table('estudiantes')->where('activo', true)->count()],
            ['Estudiantes inactivos', DB::table('estudiantes')->where('activo', false)->count()],

            ['Total de encargados', DB::table('encargados')->count()],
            ['Encargados activos', DB::table('encargados')->where('activo', true)->count()],
            ['Encargados inactivos', DB::table('encargados')->where('activo', false)->count()],

            ['Total de usuarios', DB::table('users')->count()],
            ['Administradores', DB::table('users')->where('rol', 'administrador')->count()],
            ['Directores', DB::table('users')->where('rol', 'director')->count()],
            ['Docentes', DB::table('users')->where('rol', 'docente')->count()],

            ['Total de asistencias de hoy', DB::table('asistencias')->where('fecha', $hoy)->count()],

            ['Entradas registradas hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->whereNotNull('hora_entrada')
                ->count()],

            ['Salidas registradas hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->whereNotNull('hora_salida')
                ->count()],

            ['Presentes hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->where('estado', 'presente')
                ->count()],

            ['Tardanzas hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->where('estado', 'tarde')
                ->count()],

            ['Ausentes hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->where('estado', 'ausente')
                ->count()],

            ['Pendientes de salida hoy', DB::table('asistencias')
                ->where('fecha', $hoy)
                ->whereNotNull('hora_entrada')
                ->whereNull('hora_salida')
                ->count()],

            ['Total de marcadores', DB::table('marcadores')->count()],
            ['Marcadores activos', DB::table('marcadores')->where('activo', true)->count()],
        ];

        return collect($datos);
    }

    public function headings(): array
    {
        return [
            'Indicador',
            'Valor',
        ];
    }
}
