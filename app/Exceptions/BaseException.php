<?php

namespace App\Exceptions;

use App\Traits\ApiResponseTrait;
use Exception;

class BaseException extends Exception
{
    use ApiResponseTrait;

    public function __construct($message = "", $code = 0, $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
    public function report(): void
    {

    }
    public function render()
    {
        return $this->response(
            message: $this->message,
            status: $this->code
        );
    }
}
