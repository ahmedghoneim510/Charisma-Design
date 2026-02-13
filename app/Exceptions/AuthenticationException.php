<?php

namespace App\Exceptions;

class AuthenticationException extends BaseException
{
    public static function deactivatedAccount()
    {
        return new self(__('auth.deactivated_account'), 401);
    }

    public static function invalidOTP()
    {
        return new self(__('auth.invalid_otp'), 422);
    }
    public static function expiredOTP()
    {
        return new self(__('auth.expired_otp'), 422);
    }

    public static function invalidCurrentPassword()
    {
        return new self(__('auth.invalid_current_password'), 422);
    }
}
