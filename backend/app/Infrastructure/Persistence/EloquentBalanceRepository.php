<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Balance\Balance;
use App\Domain\Balance\BalanceRepositoryInterface;
use App\Models\Balance as BalanceModel;

final class EloquentBalanceRepository implements BalanceRepositoryInterface
{
    public function findByUserId(int $userId): ?Balance
    {
        $model = BalanceModel::query()->where('user_id', $userId)->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function findByUserIdForUpdate(int $userId): ?Balance
    {
        $model = BalanceModel::query()->where('user_id', $userId)->lockForUpdate()->first();

        return $model === null ? null : $this->toDomain($model);
    }

    public function createEmptyForUser(int $userId): Balance
    {
        $model = BalanceModel::query()->create([
            'user_id' => $userId,
            'amount' => 0,
        ]);

        return $this->toDomain($model);
    }

    public function save(Balance $balance): void
    {
        BalanceModel::query()->where('user_id', $balance->userId)->update([
            'amount' => $balance->amountMinor,
        ]);
    }

    private function toDomain(BalanceModel $model): Balance
    {
        return new Balance(
            userId: (int) $model->user_id,
            amountMinor: (int) $model->amount,
        );
    }
}
