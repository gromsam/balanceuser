<?php

declare(strict_types=1);

namespace App\Domain\User;

final readonly class User
{
    public function __construct(
        public ?int $id,
        public string $login,
    ) {
        if (trim($this->login) === '') {
            throw new \InvalidArgumentException('Login must not be empty.');
        }
    }
}
