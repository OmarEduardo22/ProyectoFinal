<?php

namespace App\Http\Controllers;

use App\Exports\EstudiantesExport;
use App\Exports\AsistenciasExport;
use App\Exports\EncargadosExport;
use App\Exports\UsuariosExport;
use App\Exports\ReporteGeneralExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportacionController extends Controller
{
    public function estudiantes()
    {
        return Excel::download(
            new EstudiantesExport,
            'Estudiantes.xlsx'
        );
    }

    public function asistencias()
    {
        return Excel::download(
            new AsistenciasExport,
            'Asistencias.xlsx'
        );
    }

    public function encargados()
    {
        return Excel::download(
            new EncargadosExport,
            'Encargados.xlsx'
        );
    }

    public function usuarios()
    {
        return Excel::download(
            new UsuariosExport,
            'Usuarios.xlsx'
        );
    }

    public function reporteGeneral()
    {
        return Excel::download(
            new ReporteGeneralExport,
            'Reporte_general.xlsx'
        );
    }
}
