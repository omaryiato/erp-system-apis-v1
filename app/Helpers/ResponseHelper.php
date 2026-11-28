<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

// This Class For Response Result To return Success or error based on status comes from api
class ResponseHelper
{
    public static function message(string $key, array $replacements = []): array
    {
        return [
            'ar' => trans($key, $replacements, 'ar'),
            'en' => trans($key, $replacements, 'en'),
        ];
    }

    // This Function To return Success result
    public static function success($data = null, $message = null, int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message ?? self::message('api.operation_completed'),
            'data' => $data,
        ], $code);
    }

    public static function error($message = null, $errors = null, int $code = 500): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message ?? self::message('api.http_error'),
            'errors' => $errors ?? (object) [],
        ], $code);
    }

    /**
     * Check if a value is a valid date (any format)
     *
     * @param  mixed  $value
     * @return bool
     */
    public static function isValidDate($value)
    {
        // strtotime يحول أي string مقبول لتاريخ إلى timestamp
        return strtotime($value) !== false;
    }
}
