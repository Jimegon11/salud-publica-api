<?php

namespace App\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class ApiResponse
{
    public static function send(string $message, mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json(['success' => $status < 400, 'message' => $message, 'data' => $data], $status)
            ->header('Cache-Control', 'no-store, private');
    }

    public static function error(Throwable $e): JsonResponse
    {
        if ($e instanceof ValidationException) {
            return self::send('Datos no válidos.', $e->errors(), 422);
        }

        $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;
        $message = match ($status) {
            401 => 'Credenciales o token no válidos.',
            403 => 'Acceso denegado para este rol.',
            404 => 'Recurso no encontrado.',
            405 => 'Método no permitido.',
            429 => 'Demasiadas peticiones.',
            default => 'No se pudo procesar la petición.',
        };

        return self::send($message, null, $status)
            ->withHeaders($e instanceof HttpExceptionInterface ? $e->getHeaders() : []);
    }
}
