<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence;

use App\Domain\Operation\Operation;
use App\Domain\Operation\OperationListResult;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Domain\Operation\OperationType;
use App\Models\Operation as OperationModel;

final class EloquentOperationRepository implements OperationRepositoryInterface
{
    public function save(Operation $operation): Operation
    {
        $model = new OperationModel([
            'user_id' => $operation->userId,
            'type' => $operation->type->value,
            'amount' => $operation->amountMinor,
            'description' => $operation->description,
            'created_at' => $operation->createdAt->format('Y-m-d H:i:s'),
        ]);
        $model->save();

        return new Operation(
            id: (int) $model->id,
            userId: $operation->userId,
            type: $operation->type,
            amountMinor: $operation->amountMinor,
            description: $operation->description,
            createdAt: \DateTimeImmutable::createFromMutable($model->created_at),
        );
    }

    public function countByUserId(int $userId): int
    {
        return OperationModel::query()->where('user_id', $userId)->count();
    }

    public function findRecentByUserId(int $userId, int $limit): array
    {
        return OperationModel::query()
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn (OperationModel $m): Operation => $this->toDomain($m))
            ->all();
    }

    public function findForUserFilteredPaginated(
        int $userId,
        ?string $description,
        string $sortDirection,
        int $page,
        int $perPage,
    ): OperationListResult {
        $query = OperationModel::query()->where('user_id', $userId);

        $trimmed = $description !== null ? trim($description) : '';
        if ($trimmed !== '') {
            $query->where('description', 'like', '%'.$trimmed.'%');
        }

        $dir = strtolower($sortDirection) === 'asc' ? 'asc' : 'desc';
        $query->orderBy('created_at', $dir);

        $total = (clone $query)->count();
        $offset = ($page - 1) * $perPage;
        $items = $query->offset($offset)->limit($perPage)->get()
            ->map(fn (OperationModel $m): Operation => $this->toDomain($m))
            ->all();

        return new OperationListResult($items, $total);
    }

    private function toDomain(OperationModel $model): Operation
    {
        return new Operation(
            id: (int) $model->id,
            userId: (int) $model->user_id,
            type: OperationType::from((string) $model->type),
            amountMinor: (int) $model->amount,
            description: $model->description,
            createdAt: \DateTimeImmutable::createFromMutable($model->created_at),
        );
    }
}
