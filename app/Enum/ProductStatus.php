<?php

namespace App\Enum;

enum ProductStatus
{
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    public const DISCONTINUED = 'discontinued';

    public static function data(){
        return [
            self::ACTIVE=>__( self::ACTIVE),
            self::INACTIVE=>__( self::INACTIVE),
            self::DISCONTINUED => __( self::DISCONTINUED),
        ];
    }

    public static function values(){
        return [
            self::ACTIVE,
            self::INACTIVE,
            self::DISCONTINUED ,
        ];
    }

}
