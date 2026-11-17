<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $orden = $request->input('orden', 'apellido_asc');

        $ordenesPermitidos = [
            'apellido_asc',
            'apellido_desc',
            'nombre_asc',
            'nombre_desc',
            'codigo_asc',
            'codigo_desc',
        ];

        if (!in_array($orden, $ordenesPermitidos, true)) {
            $orden = 'apellido_asc';
        }

        if (str_starts_with($orden, 'codigo')) {
            $columna = 'codigo';
        } elseif (str_starts_with($orden, 'nombre')) {
            $columna = 'nombre';
        } else {
            $columna = 'apellido';
        }

        $direccion = str_ends_with($orden, 'desc') ? 'desc' : 'asc';

        $estudiantes = Estudiante::query()
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('codigo', 'like', "%{$buscar}%")
                        ->orWhere('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%")
                        ->orWhere('grado', 'like', "%{$buscar}%")
                        ->orWhere('seccion', 'like', "%{$buscar}%");
                });
            })
            ->orderBy($columna, $direccion)
            ->orderBy('nombre', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('estudiantes.index', compact(
            'estudiantes',
            'buscar',
            'orden'
        ));
    }

    public function create()
    {
        return view('estudiantes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'grado' => 'required|in:7mo,8vo,9no,10mo,11vo,12vo',
            'seccion' => 'required|in:A,B',
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $estudiante = DB::transaction(function () use ($datos) {
            $maxExistente = DB::table('estudiantes')
                ->whereRaw("codigo REGEXP '^E[0-9]+$'")
                ->selectRaw(
                    'COALESCE(MAX(CAST(SUBSTRING(codigo, 2) AS UNSIGNED)), 0) AS max_numero'
                )
                ->value('max_numero');

            $maxExistente = (int) $maxExistente;

            DB::table('contadores')->insertOrIgnore([
                'nombre' => 'estudiantes',
                'ultimo_numero' => $maxExistente,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $contador = DB::table('contadores')
                ->where('nombre', 'estudiantes')
                ->lockForUpdate()
                ->first();

            $ultimoNumero = max(
                (int) $contador->ultimo_numero,
                $maxExistente
            );

            $numero = $ultimoNumero + 1;

            DB::table('contadores')
                ->where('id', $contador->id)
                ->update([
                    'ultimo_numero' => $numero,
                    'updated_at' => now(),
                ]);

            $datos['codigo'] = 'E' . str_pad(
                $numero,
                4,
                '0',
                STR_PAD_LEFT
            );

            return Estudiante::create($datos);
        }, 5);

        return redirect()
            ->route('estudiantes.show', $estudiante)
            ->with(
                'success',
                'Estudiante registrado correctamente. Código asignado: ' . $estudiante->codigo
            );
    }

    public function show(Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante)
    {
        return view('estudiantes.edit', compact('estudiante'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'grado' => 'required|in:7mo,8vo,9no,10mo,11vo,12vo',
            'seccion' => 'required|in:A,B',
            'activo' => 'nullable|boolean',
        ]);

        $datos['activo'] = $request->boolean('activo');

        $estudiante->update($datos);

        return redirect()
            ->route('estudiantes.show', $estudiante)
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Estudiante $estudiante)
    {
        if ($estudiante->asistencias()->exists()) {
            return redirect()
                ->route('estudiantes.show', $estudiante)
                ->with(
                    'error',
                    'No se puede eliminar este estudiante porque tiene registros de asistencia.'
                );
        }

        $estudiante->delete();

        return redirect()
            ->route('estudiantes.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }
}
