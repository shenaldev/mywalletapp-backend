<?php

namespace App\Traits;

trait UtilsTrait
{
    /**
     * Generate Random String Token From A Set Of Chars
     */
    public function generateStringToken(int $length = 6): string
    {
        $string_set = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string_length = strlen($string_set);
        $string = str_repeat($string_set, (int) ceil($length / $string_length));
        $shuffled_string = str_shuffle($string);
        $random_string = substr($shuffled_string, 1, $length);

        return $random_string;
    }
}
