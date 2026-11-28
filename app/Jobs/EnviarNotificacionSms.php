<?php

namespace App\Jobs;

use App\Models\Estudiante;
use App\Models\Asistencia;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class EnviarNotificacionSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 30;

    public function __construct(
        public int $estudianteId,
        public string $tipo,
        public int $asistenciaId
    ) {
    }

    public function handle(SmsService $smsService): void
    {
        try {
            $estudiante = Estudiante::find($this->estudianteId);
            $asistencia = Asistencia::find($this->asistenciaId);

            if (!$estudiante || !$asistencia) {
                Log::warning('No se pudo enviar SMS: estudiante o asistencia no encontrados.', [
                    'estudiante_id' => $this->estudianteId,
                    'asistencia_id' => $this->asistenciaId,
                ]);

                return;
            }

            $telefonos = $estudiante->encargados()
                ->where('encargados.activo', true)
                ->whereNotNull('encargados.telefono')
                ->pluck('encargados.telefono')
                ->filter(fn ($telefono) => trim((string) $telefono) !== '')
                ->unique()
                ->values()
                ->all();

            if (empty($telefonos)) {
                Log::info('No se enviaron SMS: no hay encargados activos con teléfono.', [
                    'estudiante_id' => $estudiante->id,
                    'tipo' => $this->tipo,
                ]);

                return;
            }

            $campoHora = $this->tipo === 'entrada'
                ? 'hora_entrada'
                : 'hora_salida';

            $hora = Carbon::parse($asistencia->{$campoHora})
                ->format('h:i A');

            $nombreCompleto = trim(
                $estudiante->nombre . ' ' . $estudiante->apellido
            );

            $resultado = $smsService->enviar(
                $telefonos,
                [
                    $nombreCompleto,
                    $this->tipo,
                    $hora,
                ]
            );

            Log::info('Notificación SMS procesada en segundo plano.', [
                'estudiante_id' => $estudiante->id,
                'tipo' => $this->tipo,
                'enviados' => $resultado['enviados'] ?? [],
                'errores' => $resultado['errores'] ?? [],
            ]);

            if (!empty($resultado['errores'])) {
                Log::warning('Algunos SMS no pudieron enviarse.', [
                    'estudiante_id' => $estudiante->id,
                    'tipo' => $this->tipo,
                    'errores' => $resultado['errores'],
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Error al procesar notificación SMS en segundo plano.', [
                'estudiante_id' => $this->estudianteId,
                'tipo' => $this->tipo,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
