<?php

namespace App\Http\Controllers;

use App\Models\Encargado;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EncargadoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $encargados = Encargado::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%")
                        ->orWhere('telefono', 'like', "%{$buscar}%")
                        ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('encargados.index', compact('encargados', 'buscar'));
    }

    public function create()
    {
        return view('encargados.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $encargado = Encargado::create($datos);

        return redirect()
            ->route('encargados.show', $encargado)
            ->with('success', 'Encargado registrado correctamente.');
    }

    public function show(Encargado $encargado)
    {
        $encargado->load('estudiantes');

        $estudiantes = Estudiante::where('activo', true)
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        return view(
            'encargados.show',
            compact('encargado', 'estudiantes')
        );
    }

    public function edit(Encargado $encargado)
    {
        return view('encargados.edit', compact('encargado'));
    }

    public function update(Request $request, Encargado $encargado)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $encargado->update($datos);

        return redirect()
            ->route('encargados.show', $encargado)
            ->with('success', 'Encargado actualizado correctamente.');
    }

    public function destroy(Encargado $encargado)
    {
        $encargado->delete();

        return redirect()
            ->route('encargados.index')
            ->with('success', 'Encargado eliminado correctamente.');
    }

    public function asignarEstudiante(Request $request, Encargado $encargado)
    {
        $datos = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'parentesco' => 'required|string|max:50',
            'principal' => 'nullable|boolean',
        ]);

        $principal = $request->boolean('principal');

        DB::transaction(function () use ($encargado, $datos, $principal) {
            $yaExiste = $encargado->estudiantes()
                ->where('estudiantes.id', $datos['estudiante_id'])
                ->exists();

            if ($yaExiste) {
                throw new \Exception(
                    'Este estudiante ya está asociado con este encargado.'
                );
            }

            if ($principal) {
                DB::table('estudiante_encargado')
                    ->where('estudiante_id', $datos['estudiante_id'])
                    ->update([
                        'principal' => false,
                    ]);
            }

            $encargado->estudiantes()->attach(
                $datos['estudiante_id'],
                [
                    'parentesco' => $datos['parentesco'],
                    'principal' => $principal,
                ]
            );
        });

        return redirect()
            ->route('encargados.show', $encargado)
            ->with('success', 'Estudiante asociado correctamente.');
    }

    public function quitarEstudiante(
        Encargado $encargado,
        Estudiante $estudiante
    ) {
        $encargado->estudiantes()->detach($estudiante->id);

        return redirect()
            ->route('encargados.show', $encargado)
            ->with('success', 'Estudiante desvinculado correctamente.');
    }
}
