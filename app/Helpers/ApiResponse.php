<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    /**
     * Format a successful JSON response.
     */
    public static function success(mixed $data = [], string $message = '', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message !== '' ? [$message] : [],
            'error' => null,
        ], $status);
    }

    /**
     * Format an error JSON response.
     */
    public static function error(string $message, ?string $field = null, int $status = 400): JsonResponse
    {
        $errorKey = $field ?? 'error';

        return response()->json([
            'success' => false,
            'data' => [],
            'message' => [$message],
            'error' => [
                $errorKey => $message,
            ],
        ], $status);
    }
}
