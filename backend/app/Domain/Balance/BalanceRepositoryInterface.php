<?php

declare(strict_types=1);

namespace App\Domain\Balance;

interface BalanceRepositoryInterface
{
    public function findByUserId(int $userId): ?Balance;

    public function findByUserIdForUpdate(int $userId): ?Balance;

    public function createEmptyForUser(int $userId): Balance;

    public function save(Balance $balance): void;
}
