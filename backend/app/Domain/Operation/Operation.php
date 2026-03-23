<?php

declare(strict_types=1);

namespace App\Domain\Operation;

final readonly class Operation
{
    public function __construct(
        public ?int $id,
        public int $userId,
        public OperationType $type,
        public int $amountMinor,
        public ?string $description,
        public \DateTimeImmutable $createdAt,
    ) {
        if ($this->userId < 1) {
            throw new \InvalidArgumentException('Invalid user id.');
        }
        if ($this->amountMinor < 1) {
            throw new \InvalidArgumentException('Operation amount must be at least 1 minor unit.');
        }
    }
}
