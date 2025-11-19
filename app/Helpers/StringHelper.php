<?php

namespace App\Helpers;

class StringHelper
{
    public static function maskName($name)
    {
        if (!$name || trim($name) === '') {
            $name = 'Anonim';
        }

        $first = mb_substr($name, 0, 1, 'UTF-8');

        return $first . str_repeat('*', max(mb_strlen($name, 'UTF-8') - 1, 0));
    }
}
