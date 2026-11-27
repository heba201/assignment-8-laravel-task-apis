<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse as HttpJsonResponse;

trait ApiResponseTrait
{
    public function successResponse($data = null, string $message = 'Success', int $code = 200): HttpJsonResponse
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    public function errorResponse(string $message = 'Error', int $code = 400, $errors = null): HttpJsonResponse
    {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'errors'  => $errors,
        ], $code);
    }
}
