<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class MoveCategoryData extends Data
{
    /**
     * @param  'up'|'down'  $direction
     */
    public function __construct(
        public string $direction,
    ) {}
}
