<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Estudiante;
use App\Models\Marcador;
use App\Models\Configuracion;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');
        $fecha = $request->input('fecha');
        $grado = $request->input('grado');
        $seccion = $request->input('seccion');
        $estado = $request->input('estado');
        $marcador = $request->input('marcador');

        if ($estado === 'ausente') {
            $fecha = $fecha ?: now()->toDateString();

            $estudiantes = Estudiante::query()
                ->where('activo', true)
                ->when($buscar, function ($query) use ($buscar) {
                    $query->where(function ($q) use ($buscar) {
                        $q->where('codigo', 'like', "%{$buscar}%")
                            ->orWhere('nombre', 'like', "%{$buscar}%")
                            ->orWhere('apellido', 'like', "%{$buscar}%");
                    });
                })
                ->when($grado, fn ($query) => $query->where('grado', $grado))
                ->when($seccion, fn ($query) => $query->where('seccion', $seccion))
                ->whereNotIn('id', function ($query) use ($fecha) {
                    $query->select('estudiante_id')
                        ->from('asistencias')
                        ->whereDate('fecha', $fecha)
                        ->whereNotNull('hora_entrada');
                })
                ->orderBy('apellido')
                ->orderBy('nombre')
                ->paginate(15)
                ->withQueryString();

            $estudiantes->getCollection()->transform(function ($estudiante) use ($fecha) {
                $asistencia = new Asistencia([
                    'fecha' => $fecha,
                    'estado' => 'ausente',
                    'hora_entrada' => null,
                    'hora_salida' => null,
                ]);

                $asistencia->setRelation('estudiante', $estudiante);
                $asistencia->setRelation('marcador', null);

                return $asistencia;
            });

            $asistencias = $estudiantes;
        } else {
            $asistencias = Asistencia::with(['estudiante', 'marcador'])
                ->when($buscar, function ($query) use ($buscar) {
                    $query->whereHas('estudiante', function ($q) use ($buscar) {
                        $q->where('codigo', 'like', "%{$buscar}%")
                            ->orWhere('nombre', 'like', "%{$buscar}%")
                            ->orWhere('apellido', 'like', "%{$buscar}%");
                    });
                })
                ->when($fecha, fn ($query) => $query->whereDate('fecha', $fecha))
                ->when($grado, function ($query) use ($grado) {
                    $query->whereHas('estudiante', fn ($q) => $q->where('grado', $grado));
                })
                ->when($seccion, function ($query) use ($seccion) {
                    $query->whereHas('estudiante', fn ($q) => $q->where('seccion', $seccion));
                })
                ->when($estado, fn ($query) => $query->where('estado', $estado))
                ->when($marcador, fn ($query) => $query->where('marcador_id', $marcador))
                ->orderByDesc('fecha')
                ->orderByDesc('hora_entrada')
                ->paginate(15)
                ->withQueryString();
        }

        $grados = Estudiante::query()
            ->select('grado')
            ->whereNotNull('grado')
            ->distinct()
            ->orderBy('grado')
            ->pluck('grado');

        $secciones = Estudiante::query()
            ->select('seccion')
            ->whereNotNull('seccion')
            ->distinct()
            ->orderBy('seccion')
            ->pluck('seccion');

        $marcadores = Marcador::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('asistencias.index', compact(
            'asistencias',
            'buscar',
            'fecha',
            'grado',
            'seccion',
            'estado',
            'marcador',
            'grados',
            'secciones',
            'marcadores'
        ));
    }

    public function show(Asistencia $asistencia)
    {
        $asistencia->load([
            'estudiante',
            'marcador',
            'notificaciones.encargado',
        ]);

        return view('asistencias.show', compact('asistencia'));
    }

    public function edit(Asistencia $asistencia)
    {
        $asistencia->load('estudiante');

        return view('asistencias.edit', compact('asistencia'));
    }

    public function update(Request $request, Asistencia $asistencia)
    {
        $datos = $request->validate([
            'fecha' => 'required|date',
            'hora_entrada' => 'nullable|date_format:H:i',
            'hora_salida' => 'nullable|date_format:H:i|after_or_equal:hora_entrada',
            'estado' => 'required|in:presente,tarde,ausente',
        ]);

        $asistencia->update($datos);

        return redirect()
            ->route('asistencias.show', $asistencia)
            ->with('success', 'Registro de asistencia actualizado correctamente.');
    }

    public function destroy(Asistencia $asistencia)
    {
        $asistencia->delete();

        return redirect()
            ->route('asistencias.index')
            ->with('success', 'Registro de asistencia eliminado correctamente.');
    }

    public function registrarEntrada(Request $request, SmsService $smsService)
    {
        return $this->procesarRegistro($request, 'entrada', $smsService);
    }

    public function registrarSalida(Request $request)
    {
        return $this->procesarRegistro($request, 'salida', null);
    }

    private function procesarRegistro(
        Request $request,
        string $tipo,
        ?SmsService $smsService
    ) {
        $datos = $request->validate([
            'codigo' => 'required|string|max:50',
            'marcador_codigo' => 'required|string|max:50',
        ]);

        $estudiante = Estudiante::where('codigo', $datos['codigo'])
            ->where('activo', true)
            ->first();

        if (!$estudiante) {
            return response()->json([
                'success' => false,
                'message' => 'Estudiante no encontrado o inactivo.',
            ], 404);
        }

        $marcador = Marcador::where('codigo', $datos['marcador_codigo'])
            ->where('activo', true)
            ->first();

        if (!$marcador) {
            return response()->json([
                'success' => false,
                'message' => 'Marcador no encontrado o inactivo.',
            ], 404);
        }

        $resultado = DB::transaction(function () use ($estudiante, $marcador, $tipo) {
            $ahora = now();
            $fechaActual = $ahora->toDateString();
            $horaActual = $ahora->toTimeString();

            $asistencia = Asistencia::where('estudiante_id', $estudiante->id)
                ->where('fecha', $fechaActual)
                ->lockForUpdate()
                ->first();

            if ($tipo === 'entrada') {
                if ($asistencia && $asistencia->hora_entrada) {
                    return [
                        'success' => false,
                        'status' => 409,
                        'message' => 'El estudiante ya tiene una entrada registrada hoy.',
                    ];
                }

                $configHoraEntrada = Configuracion::where('clave', 'hora_entrada')
                    ->value('valor') ?? '07:00';

                $configTolerancia = (int) (
                    Configuracion::where('clave', 'tolerancia_entrada')
                        ->value('valor') ?? 10
                );

                $horaLimiteEntrada = $ahora->copy()
                    ->setTimeFromTimeString($configHoraEntrada)
                    ->addMinutes($configTolerancia);

                $estado = $ahora->greaterThan($horaLimiteEntrada)
                    ? 'tarde'
                    : 'presente';

                if (!$asistencia) {
                    $asistencia = Asistencia::create([
                        'estudiante_id' => $estudiante->id,
                        'marcador_id' => $marcador->id,
                        'fecha' => $fechaActual,
                        'hora_entrada' => $horaActual,
                        'estado' => $estado,
                    ]);
                } else {
                    $asistencia->update([
                        'marcador_id' => $marcador->id,
                        'hora_entrada' => $horaActual,
                        'estado' => $estado,
                    ]);
                }

                return [
                    'success' => true,
                    'tipo' => 'entrada',
                    'status' => 201,
                    'message' => $estado === 'tarde'
                        ? 'Entrada registrada. El estudiante llegó tarde.'
                        : 'Entrada registrada correctamente.',
                    'asistencia' => $asistencia->fresh(),
                ];
            }

            if (!$asistencia || !$asistencia->hora_entrada) {
                return [
                    'success' => false,
                    'status' => 409,
                    'message' => 'No se puede registrar la salida porque el estudiante no tiene una entrada registrada hoy.',
                ];
            }

            if ($asistencia->hora_salida) {
                return [
                    'success' => false,
                    'status' => 409,
                    'message' => 'El estudiante ya tiene una salida registrada hoy.',
                ];
            }

            $asistencia->update([
                'hora_salida' => $horaActual,
            ]);

            return [
                'success' => true,
                'tipo' => 'salida',
                'status' => 200,
                'message' => 'Salida registrada correctamente.',
                'asistencia' => $asistencia->fresh(),
            ];
        });

        if (!$resultado['success']) {
            return response()->json([
                'success' => false,
                'message' => $resultado['message'],
            ], $resultado['status']);
        }

        // Enviar SMS en todas las entradas registradas,
        // independientemente de si el estudiante llegó tarde o temprano.
        if ($tipo === 'entrada' && $smsService !== null) {
            try {
                $telefonos = $estudiante->encargados()
                    ->where('encargados.activo', true)
                    ->whereNotNull('encargados.telefono')
                    ->pluck('encargados.telefono')
                    ->filter(fn ($telefono) => trim((string) $telefono) !== '')
                    ->unique()
                    ->values()
                    ->all();

                Log::info('Preparando SMS de entrada.', [
                    'estudiante_id' => $estudiante->id,
                    'estado_asistencia' => $resultado['asistencia']->estado,
                    'cantidad_telefonos' => count($telefonos),
                    'telefonos' => $telefonos,
                ]);

                if (!empty($telefonos)) {
                    $hora = Carbon::parse(
                        $resultado['asistencia']->hora_entrada
                    )->format('h:i A');

                    $nombreCompleto = trim(
                        $estudiante->nombre . ' ' . $estudiante->apellido
                    );

                    $envio = $smsService->enviar(
                        $telefonos,
                        [
                            $nombreCompleto,
                            'entrada',
                            $hora,
                        ]
                    );

                    Log::info('Resultado del envío de SMS de entrada.', [
                        'estudiante_id' => $estudiante->id,
                        'estado_asistencia' => $resultado['asistencia']->estado,
                        'resultado' => $envio,
                    ]);
                } else {
                    Log::warning('No se enviaron SMS porque el estudiante no tiene teléfonos de encargados activos.', [
                        'estudiante_id' => $estudiante->id,
                    ]);
                }
            } catch (\Throwable $e) {
                Log::error('Error al enviar SMS de entrada.', [
                    'estudiante_id' => $estudiante->id,
                    'estado_asistencia' => $resultado['asistencia']->estado,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'tipo' => $resultado['tipo'],
            'message' => $resultado['message'],
            'estudiante' => [
                'codigo' => $estudiante->codigo,
                'nombre' => $estudiante->nombre,
                'apellido' => $estudiante->apellido,
                'grado' => $estudiante->grado,
                'seccion' => $estudiante->seccion,
            ],
            'asistencia' => $resultado['asistencia'],
        ], $resultado['status']);
    }
}
