<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class CategoryData extends Data
{
    public function __construct(
        public string $name,
        public ?string $icon = null,
        public ?bool $primary = null,
    ) {}
}
