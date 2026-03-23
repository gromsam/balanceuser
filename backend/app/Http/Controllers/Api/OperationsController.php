<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Application\Dto\OperationViewDto;
use App\Application\UseCase\ListUserOperationsUseCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class OperationsController extends ApiController
{
    public function __invoke(Request $request, ListUserOperationsUseCase $useCase): JsonResponse
    {
        $validated = $request->validate([
            'description' => ['sometimes', 'nullable', 'string', 'max:500'],
            'sort' => ['sometimes', 'string', 'in:asc,desc'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $user = $request->user();
        $description = isset($validated['description']) ? (string) $validated['description'] : null;
        $sort = isset($validated['sort']) ? (string) $validated['sort'] : 'desc';
        $page = isset($validated['page']) ? (int) $validated['page'] : 1;
        $perPage = isset($validated['per_page']) ? (int) $validated['per_page'] : 15;

        $result = $useCase->execute((int) $user->id, $description, $sort, $page, $perPage);

        $lastPage = max(1, (int) ceil($result->total / $perPage));

        return response()->json([
            'data' => array_map(
                fn (OperationViewDto $op): array => [
                    'id' => $op->id,
                    'type' => $op->type,
                    'amount' => $op->amount,
                    'description' => $op->description,
                    'created_at' => $op->createdAtIso,
                ],
                $result->items,
            ),
            'meta' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $result->total,
                'last_page' => $lastPage,
            ],
        ]);
    }
}
