<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class ApiResponse
{
    public static function success(
        mixed $data = null,
        string $message = 'OK',
        int $code = 200,
        array $metadata = []
    ): JsonResponse {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => self::transformData($data),
            'metadata' => array_merge(self::baseMetadata(), self::paginationMeta($data), $metadata),
            'errors' => null,
        ], $code);
    }

    public static function error(
        string $message = 'Something went wrong',
        int $code = 400,
        mixed $errors = null,
        string $errorCode = 'GENERIC_ERROR'
    ): JsonResponse {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null,
            'metadata' => self::baseMetadata(),
            'errors' => $errors,
            'error_code' => $errorCode,
        ], $code);
    }

    protected static function baseMetadata(): array
    {
        return [
            'timestamp' => now()->toIso8601String(),
            'request_id' => request()->header('X-Request-Id', (string) Str::uuid()),
        ];
    }

    protected static function paginationMeta($data): array
    {
        if ($data instanceof LengthAwarePaginator) {
            return [
                'pagination' => [
                    'current_page' => $data->currentPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'last_page' => $data->lastPage(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                ],
            ];
        }
        return [];
    }

    protected static function transformData($data)
    {
        return $data instanceof LengthAwarePaginator ? $data->items() : $data;
    }
}
