<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait UtilsTrait
{
    /**
     * Generate a cryptographically secure random alphanumeric token.
     */
    public function generateStringToken(int $length = 6): string
    {
        return Str::random($length);
    }
}
