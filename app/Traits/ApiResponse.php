<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
trait ApiResponse
{


    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $statusCode = 200,
        array $meta = []
    ): JsonResponse {

        $response = [
            'success' => true,
            'message' => $message,
        ];

        // Handle Pagination
        if ($data instanceof LengthAwarePaginator || $data instanceof Paginator) {

            $response['data'] = $data->items();

            $response['meta'] = array_merge([
                'current_page' => $data->currentPage(),
                'last_page' => method_exists($data, 'lastPage') ? $data->lastPage() : null,
                'per_page' => $data->perPage(),
                'total' => method_exists($data, 'total') ? $data->total() : null,
            ], $meta);

        } else {

            if ($data !== null) {
                $response['data'] = $data;
            }

            if (!empty($meta)) {
                $response['meta'] = $meta;
            }
        }

        return response()->json($response, $statusCode);
    }



    protected function errorResponse(
        string $message = 'An error occurred',
        int $statusCode = 400,
        array $errors = []
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    protected function paginatedResponse(
        $paginator,
        string $message = 'Success',
        int $statusCode = 200,
        $resourceClass = null
    ): JsonResponse {
        $items = $resourceClass
            ? $resourceClass::collection($paginator->items())->resolve()
            : $paginator->items();

        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $items,
            'meta' => [
                'pagination' => [
                    'total' => $paginator->total(),
                    'per_page' => $paginator->perPage(),
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'from' => $paginator->firstItem(),
                    'to' => $paginator->lastItem(),
                ],
            ],
        ], $statusCode);
    }

    protected function notFoundResponse(string $message = 'Resource not found'): JsonResponse
    {
        return $this->errorResponse($message, 404);
    }

    protected function validationErrorResponse(array $errors): JsonResponse
    {
        return $this->errorResponse('Validation failed', 422, $errors);
    }
}
