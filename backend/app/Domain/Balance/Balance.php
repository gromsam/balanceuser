<?php

declare(strict_types=1);

namespace App\Domain\Balance;

final readonly class Balance
{
    public function __construct(
        public int $userId,
        public int $amountMinor,
    ) {
        if ($this->userId < 1) {
            throw new \InvalidArgumentException('Invalid user id.');
        }
        if ($this->amountMinor < 0) {
            throw new \InvalidArgumentException('Balance cannot be negative.');
        }
    }
}
