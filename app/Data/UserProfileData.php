<?php

namespace App\Data;

use Illuminate\Http\UploadedFile;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapInputName(SnakeCaseMapper::class)]
class UserProfileData extends Data
{
    public function __construct(
        public string $name,
        public string $defaultCurrency,
        public ?UploadedFile $avatar = null,
    ) {}
}
