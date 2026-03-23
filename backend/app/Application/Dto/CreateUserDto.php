<?php

declare(strict_types=1);

namespace App\Application\Dto;

final readonly class CreateUserDto
{
    public function __construct(
        public string $login,
        public string $plainPassword,
    ) {}
}
