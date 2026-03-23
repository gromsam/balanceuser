<?php

declare(strict_types=1);

namespace App\Application\Dto;

final readonly class DebitBalanceDto
{
    public function __construct(
        public int $userId,
        public string $amount,
        public ?string $description = null,
    ) {}
}
