<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SmsService
{
    private const CACHE_TOKEN = 'webshn_token';

    public function enviar(string|array $telefonos, array $variables, ?int $plantilla = null): array
    {
        $lista = array_values(array_unique(array_filter((array) $telefonos)));

        if (empty($lista)) {
            throw new \RuntimeException('No hay teléfonos de destino.');
        }

        $numeros   = array_map(fn ($t) => $this->formatear($t), $lista);
        $variables = array_values(array_map(fn ($v) => Str::ascii((string) $v), $variables));

        if (config('services.sms.driver') === 'log') {
            Log::info('SMS SIMULADO', ['para' => $numeros, 'variables' => $variables]);

            return [
                'enviados' => array_map(fn ($n) => ['telefono' => $n, 'message_id' => null], $numeros),
                'errores'  => [],
            ];
        }

        $plantilla ??= (int) config('services.webshn.template_id');

        if (! $plantilla) {
            throw new \RuntimeException('Falta WEBSHN_TEMPLATE_ID en el .env.');
        }

        $enviados = [];
        $errores  = [];

        foreach ($numeros as $numero) {
            try {
                $respuesta = $this->llamar('post', '/sms/send', [
                    'template_id' => $plantilla,
                    'msisdn'      => $numero,
                    'variables'   => $variables,
                ]);

                $enviados[] = [
                    'telefono'   => $numero,
                    'message_id' => $respuesta['message_id'] ?? null,
                ];
            } catch (\RuntimeException $e) {
                $errores[] = [
                    'telefono' => $numero,
                    'error'    => $e->getMessage(),
                ];
            }
        }

        return ['enviados' => $enviados, 'errores' => $errores];
    }

    public function saldo(): array
    {
        return $this->llamar('get', '/balance');
    }

    public function plantillas(): array
    {
        return $this->llamar('get', '/templates');
    }

    public function estado(int $mensajeId): array
    {
        return $this->llamar('get', '/messages/' . $mensajeId);
    }

    private function llamar(string $metodo, string $ruta, array $datos = [], bool $reintentar = true): array
    {
        $respuesta = Http::acceptJson()
            ->asJson()
            ->timeout(20)
            ->withToken($this->token())
            ->{$metodo}($this->url($ruta), $datos);

        $codigo = $respuesta->json('code');

        if ($reintentar && ($respuesta->status() === 401 || (int) $codigo === 10)) {
            Cache::forget(self::CACHE_TOKEN);

            return $this->llamar($metodo, $ruta, $datos, false);
        }

        if ($respuesta->failed() || ($codigo !== null && (int) $codigo !== 0)) {
            throw new \RuntimeException($this->mensajeError($codigo, $respuesta));
        }

        return $respuesta->json() ?? [];
    }

    private function token(): string
    {
        return Cache::remember(self::CACHE_TOKEN, 3300, function () {
            $key    = config('services.webshn.key');
            $secret = config('services.webshn.secret');

            if (! $key || ! $secret) {
                throw new \RuntimeException('Faltan WEBSHN_API_KEY y WEBSHN_API_SECRET en el .env.');
            }

            $respuesta = Http::acceptJson()
                ->asJson()
                ->timeout(20)
                ->post($this->url('/auth/token'), [
                    'apiKey' => $key,
                    'secret' => $secret,
                ]);

            $token = $respuesta->json('token');

            if ($respuesta->failed() || ! $token) {
                throw new \RuntimeException(
                    'No se pudo obtener el token: ' . $this->mensajeError($respuesta->json('code'), $respuesta)
                );
            }

            return $token;
        });
    }

    private function url(string $ruta): string
    {
        return rtrim(config('services.webshn.url'), '/') . $ruta;
    }

    private function mensajeError($codigo, $respuesta): string
    {
        $texto = match ((int) $codigo) {
            10      => 'Autenticación inválida o token vencido (código 10).',
            12      => 'Parámetros inválidos: revisa el número o las variables (código 12).',
            14      => 'Plantilla no encontrada o no aprobada (código 14).',
            20      => 'Saldo insuficiente (código 20).',
            29      => 'Límite de 120 peticiones por minuto excedido (código 29).',
            default => 'Error HTTP ' . $respuesta->status() . ': ' . $respuesta->body(),
        };

        $detalle = $respuesta->json('message');

        return $detalle ? $texto . ' ' . $detalle : $texto;
    }

    private function formatear(string $telefono): string
    {
        $solo = preg_replace('/\D/', '', $telefono);

        if (strlen($solo) === 8) {
            $solo = '504' . $solo;
        }

        return $solo;
    }
}