<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\Dto\DashboardViewDto;
use App\Application\Dto\OperationViewDto;
use App\Application\UseCase\GetUserDashboardUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class DashboardController extends ApiController
{
    public function __invoke(Request $request, GetUserDashboardUseCase $useCase): JsonResponse
    {
        $user = $request->user();
        $dto = $useCase->execute((int) $user->id);

        return response()->json($this->serializeDashboard($dto));
    }

    /**
     * @return array{balance: array{amount: string}, operations: list<array<string, mixed>>}
     */
    private function serializeDashboard(DashboardViewDto $dto): array
    {
        return [
            'balance' => [
                'amount' => $dto->balanceAmount,
            ],
            'operations' => array_map(
                fn (OperationViewDto $op): array => $this->serializeOperation($op),
                $dto->operations,
            ),
        ];
    }

    /**
     * @return array{id: int, type: string, amount: string, description: string|null, created_at: string}
     */
    private function serializeOperation(OperationViewDto $op): array
    {
        return [
            'id' => $op->id,
            'type' => $op->type,
            'amount' => $op->amount,
            'description' => $op->description,
            'created_at' => $op->createdAtIso,
        ];
    }
}
