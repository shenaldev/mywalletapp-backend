<?php

namespace App\Http\Helpers;

class ErrorResponse
{
    /**
     * Create Errors Array To Display Errors Of Validation And Other Errors
     * example: ['email' => ['The email has already been taken.']]
     *
     * @param  array<string, string>  $error
     * @return array{errors: array<string, list<string>>}
     */
    public static function errorList(array $error): array
    {
        $errorList = [];
        foreach ($error as $key => $value) {
            $errorList[$key] = [$value];
        }

        return ['errors' => $errorList];
    }
}
