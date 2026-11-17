<?php

namespace App\Http\Controllers;

use App\Models\Marcador;
use Illuminate\Http\Request;

class MarcadorController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $marcadores = Marcador::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('codigo', 'like', "%{$buscar}%")
                        ->orWhere('nombre', 'like', "%{$buscar}%")
                        ->orWhere('ubicacion', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('marcadores.index', compact('marcadores', 'buscar'));
    }

    public function create()
    {
        return view('marcadores.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'codigo' => 'required|string|max:50|unique:marcadores,codigo',
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $marcador = Marcador::create($datos);

        return redirect()
            ->route('marcadores.show', $marcador)
            ->with('success', 'Marcador registrado correctamente.');
    }

    public function show(Marcador $marcador)
    {
        $asistenciasCount = $marcador->asistencias()->count();

        return view(
            'marcadores.show',
            compact('marcador', 'asistenciasCount')
        );
    }

    public function edit(Marcador $marcador)
    {
        return view('marcadores.edit', compact('marcador'));
    }

    public function update(Request $request, Marcador $marcador)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'codigo' => 'required|string|max:50|unique:marcadores,codigo,' . $marcador->id,
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $marcador->update($datos);

        return redirect()
            ->route('marcadores.show', $marcador)
            ->with('success', 'Marcador actualizado correctamente.');
    }

    public function destroy(Marcador $marcador)
    {
        if ($marcador->asistencias()->exists()) {
            return redirect()
                ->route('marcadores.show', $marcador)
                ->with('error', 'No se puede eliminar este marcador porque tiene registros de asistencia.');
        }

        $marcador->delete();

        return redirect()
            ->route('marcadores.index')
            ->with('success', 'Marcador eliminado correctamente.');
    }
}