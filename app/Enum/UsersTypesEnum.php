<?php

namespace App\Enum;

enum UsersTypesEnum
{
    const ADMIN="admin";
    const USER="user";

    public static function getTypes(): array
    {
        return [
            self::ADMIN=>__(self::ADMIN),
            self::USER=>__(self::USER),
        ];
    }
}
