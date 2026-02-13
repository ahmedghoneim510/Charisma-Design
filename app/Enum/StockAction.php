<?php

namespace App\Enum;

enum StockAction
{
    public const INCREMENT = 'increment';
    public const DECREMENT = 'decrement';

    public static function data()
    {
        return [
             self::INCREMENT => __(self::INCREMENT),
             self::DECREMENT => __(self::DECREMENT),
        ];
    }
    public static function values()
    {
        return [
             self::INCREMENT,
             self::DECREMENT,
        ];
    }

}
