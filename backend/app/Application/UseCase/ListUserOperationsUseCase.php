<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Dto\OperationViewDto;
use App\Application\Dto\PaginatedOperationViewsDto;
use App\Domain\Operation\Operation;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Support\Money;

final readonly class ListUserOperationsUseCase
{
    public function __construct(
        private OperationRepositoryInterface $operations,
    ) {}

    /**
     * @param  positive-int  $page
     * @param  positive-int  $perPage
     */
    public function execute(
        int $userId,
        ?string $description,
        string $sort,
        int $page,
        int $perPage,
    ): PaginatedOperationViewsDto {
        $sortNorm = strtolower($sort) === 'asc' ? 'asc' : 'desc';

        $pageResult = $this->operations->findForUserFilteredPaginated(
            $userId,
            $description,
            $sortNorm,
            $page,
            $perPage,
        );

        $items = array_map(fn (Operation $op): OperationViewDto => $this->mapOperation($op), $pageResult->items);

        return new PaginatedOperationViewsDto($items, $pageResult->total);
    }

    private function mapOperation(Operation $op): OperationViewDto
    {
        return new OperationViewDto(
            id: (int) $op->id,
            type: $op->type->value,
            amount: Money::minorToDisplay($op->amountMinor),
            description: $op->description,
            createdAtIso: $op->createdAt->format(\DateTimeInterface::ATOM),
        );
    }
}
