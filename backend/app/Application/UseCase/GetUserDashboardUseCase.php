<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Application\Dto\DashboardViewDto;
use App\Application\Dto\OperationViewDto;
use App\Domain\Balance\BalanceRepositoryInterface;
use App\Domain\Operation\Operation;
use App\Domain\Operation\OperationRepositoryInterface;
use App\Support\Money;

final readonly class GetUserDashboardUseCase
{
    public function __construct(
        private BalanceRepositoryInterface $balances,
        private OperationRepositoryInterface $operations,
    ) {}

    public function execute(int $userId): DashboardViewDto
    {
        $balance = $this->balances->findByUserId($userId);
        $minor = $balance === null ? 0 : $balance->amountMinor;
        $display = Money::minorToDisplay($minor);

        $recent = $this->operations->findRecentByUserId($userId, 5);

        return new DashboardViewDto(
            balanceAmount: $display,
            operations: array_map(fn (Operation $op): OperationViewDto => $this->mapOperation($op), $recent),
        );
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
