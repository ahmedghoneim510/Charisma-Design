<?php

namespace App\Exceptions;

class CoreLogicException extends BaseException
{
    public static function canNotDelete()
    {
        return new self(__('messages.exceptions.can_not_delete'), 422);
    }
    public static function canNotDeactivate()
    {
        return new self(__('messages.exceptions.can_not_deactivate'), 422);
    }
}
