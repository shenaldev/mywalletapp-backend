<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class IncomeData extends Data
{
    public function __construct(
        public string $source,
        public float $amount,
        public string $date,
        public ?string $note = null,
    ) {}
}
