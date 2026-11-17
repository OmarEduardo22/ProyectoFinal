<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Estudiante;
use App\Models\Marcador;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = now()->toDateString();

        $totalEstudiantes = Estudiante::count();

        $estudiantesActivos = Estudiante::where('activo', true)->count();

        $estudiantesInactivos = Estudiante::where('activo', false)->count();

        $asistenciasHoy = Asistencia::where('fecha', $hoy)->count();

        $entradasHoy = Asistencia::where('fecha', $hoy)
            ->whereNotNull('hora_entrada')
            ->count();

        $salidasHoy = Asistencia::where('fecha', $hoy)
            ->whereNotNull('hora_salida')
            ->count();

        $tardanzasHoy = Asistencia::where('fecha', $hoy)
            ->where('estado', 'tarde')
            ->count();

        $presentesHoy = Asistencia::where('fecha', $hoy)
            ->where('estado', 'presente')
            ->count();

        $ausentesHoy = Asistencia::where('fecha', $hoy)
            ->where('estado', 'ausente')
            ->count();

        $pendientesSalida = Asistencia::where('fecha', $hoy)
            ->whereNotNull('hora_entrada')
            ->whereNull('hora_salida')
            ->count();

        $marcadoresActivos = Marcador::where('activo', true)->count();

        $totalMarcadores = Marcador::count();

        $ultimasAsistencias = Asistencia::with([
            'estudiante',
            'marcador'
        ])
            ->orderByDesc('fecha')
            ->orderByDesc('hora_entrada')
            ->limit(8)
            ->get();

        $asistenciasPorDia = Asistencia::select(
                'fecha',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN estado = 'presente' THEN 1 ELSE 0 END) as presentes"),
                DB::raw("SUM(CASE WHEN estado = 'tarde' THEN 1 ELSE 0 END) as tardanzas")
            )
            ->whereBetween('fecha', [
                now()->subDays(6)->toDateString(),
                $hoy
            ])
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        $asistenciaPorEstado = [
            'presentes' => $presentesHoy,
            'tardanzas' => $tardanzasHoy,
            'ausentes' => $ausentesHoy,
        ];

        $asistenciasPorGrado = Asistencia::join(
                'estudiantes',
                'asistencias.estudiante_id',
                '=',
                'estudiantes.id'
            )
            ->where('asistencias.fecha', $hoy)
            ->select(
                'estudiantes.grado',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('estudiantes.grado')
            ->orderBy('estudiantes.grado')
            ->get();

        $estudiantesPorGrado = Estudiante::where('activo', true)
            ->select(
                'grado',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('grado')
            ->orderBy('grado')
            ->get();

        return view('dashboard', compact(
            'totalEstudiantes',
            'estudiantesActivos',
            'estudiantesInactivos',
            'asistenciasHoy',
            'entradasHoy',
            'salidasHoy',
            'tardanzasHoy',
            'presentesHoy',
            'ausentesHoy',
            'pendientesSalida',
            'marcadoresActivos',
            'totalMarcadores',
            'ultimasAsistencias',
            'asistenciasPorDia',
            'asistenciaPorEstado',
            'asistenciasPorGrado',
            'estudiantesPorGrado'
        ));
    }
}