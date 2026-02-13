<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class CustomException extends Exception
{
    protected bool $success;
    protected array $errors;
    protected int $status;

    public function __construct(bool $success, array $errors, int $status = 400)
    {
        parent::__construct();
        $this->success = $success;
        $this->errors = $errors;
        $this->status = $status;
    }

    /**
     * Render the exception into an HTTP response.
     *
     * @return JsonResponse
     */
    public function render(): JsonResponse
    {
        return response()->json([

            'success' => $this->success,
            'message' => $this->message??'',
            'data' => $this->data??null,
            'errors' => $this->errors,
            'status' => $this->status,

        ], $this->status);
    }
}
