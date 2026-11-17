<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $horaEntrada = Configuracion::where('clave', 'hora_entrada')->first();
        $tolerancia = Configuracion::where('clave', 'tolerancia_entrada')->first();

        return view('configuracion.index', compact(
            'horaEntrada',
            'tolerancia'
        ));
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'hora_entrada' => 'required|date_format:H:i',
            'tolerancia_entrada' => 'required|integer|min:0|max:120',
        ]);

        Configuracion::updateOrCreate(
            ['clave' => 'hora_entrada'],
            [
                'valor' => $datos['hora_entrada'],
                'descripcion' => 'Hora límite para considerar una entrada como presente.',
            ]
        );

        Configuracion::updateOrCreate(
            ['clave' => 'tolerancia_entrada'],
            [
                'valor' => $datos['tolerancia_entrada'],
                'descripcion' => 'Minutos de tolerancia después de la hora de entrada.',
            ]
        );

        return redirect()
            ->route('configuracion.index')
            ->with('success', 'Configuración de asistencia actualizada correctamente.');
    }
}