<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapInputName(SnakeCaseMapper::class)]
class PaymentData extends Data
{
    public function __construct(
        public string $name,
        public float $amount,
        public string $date,
        public int $categoryId,
        public int $paymentMethodId,
        public ?string $note = null,
    ) {}
}
